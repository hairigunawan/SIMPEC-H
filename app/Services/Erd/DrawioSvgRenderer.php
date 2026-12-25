<?php

namespace App\Services\Erd;

use DOMDocument;
use DOMElement;

class DrawioSvgRenderer
{
    private array $shapes = [];

    public function render(string $xml): string
    {
        $doc = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $loaded = $doc->loadXML($xml, LIBXML_NONET | LIBXML_COMPACT);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        if (! $loaded) {
            throw new \RuntimeException('XML Draw.io tidak dapat diparse untuk render SVG.');
        }

        $models = $doc->getElementsByTagName('mxGraphModel');
        if ($models->length !== 1) {
            throw new \RuntimeException('Draw.io harus memiliki tepat satu mxGraphModel.');
        }
        $model = $models->item(0);
        $width = (float) $model->getAttribute('pageWidth');
        $height = (float) $model->getAttribute('pageHeight');

        $root = null;
        foreach ($model->childNodes as $child) {
            if ($child instanceof DOMElement && $child->tagName === 'root') {
                $root = $child;
                break;
            }
        }
        if ($root === null) {
            throw new \RuntimeException('Elemen root Draw.io tidak ditemukan.');
        }

        $vertices = [];
        $edges = [];
        foreach ($root->childNodes as $child) {
            if (! $child instanceof DOMElement || $child->tagName !== 'mxCell') {
                continue;
            }
            if ($child->getAttribute('vertex') === '1') {
                $vertices[] = $child;
            } elseif ($child->getAttribute('edge') === '1') {
                $edges[] = $child;
            }
        }

        $this->shapes = [];
        foreach ($vertices as $cell) {
            $properties = $this->properties($cell);
            $geometry = $this->geometry($cell);
            if ($geometry === null) {
                continue;
            }
            $properties['geometry'] = $geometry;
            $properties['id'] = $cell->getAttribute('id');
            $properties['value'] = $cell->getAttribute('value');
            $this->shapes[$properties['id']] = $properties;
        }

        $parts = [];
        $parts[] = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$this->num($width).'" height="'.$this->num($height).'" viewBox="0 0 '.$this->num($width).' '.$this->num($height).'">';
        $parts[] = '<rect x="0" y="0" width="'.$this->num($width).'" height="'.$this->num($height).'" fill="#ffffff"/>';

        $edgeLabels = [];
        foreach ($edges as $edgeCell) {
            $line = $this->renderEdge($edgeCell, $edgeLabels);
            if ($line !== '') {
                $parts[] = $line;
            }
        }

        foreach ($this->shapes as $shape) {
            $parts[] = $this->renderVertex($shape);
        }

        foreach ($edgeLabels as $label) {
            $parts[] = $this->renderEdgeLabel($label);
        }

        $parts[] = '</svg>';

        return implode("\n", $parts)."\n";
    }

    private function renderVertex(array $shape): string
    {
        $geometry = $shape['geometry'];
        $x = $geometry['x'];
        $y = $geometry['y'];
        $w = $geometry['width'];
        $h = $geometry['height'];
        $cx = $x + $w / 2;
        $cy = $y + $h / 2;
        $shapeType = $shape['shape'];
        $style = $shape['style'];
        $parts = [];

        if ($shapeType === 'ellipse') {
            $dashed = $this->isDashed($style) ? ' stroke-dasharray="6 4"' : '';
            $parts[] = '<ellipse cx="'.$this->num($cx).'" cy="'.$this->num($cy).'" rx="'.$this->num($w / 2).'" ry="'.$this->num($h / 2).'" fill="#ffffff" stroke="#000000" stroke-width="1.5"'.$dashed.'/>';
        } elseif ($shapeType === 'diamond') {
            $dashed = $this->isDashed($style) ? ' stroke-dasharray="8 5"' : '';
            $points = $this->num($cx).','.$this->num($y).' '.$this->num($x + $w).','.$this->num($cy).' '.$this->num($cx).','.$this->num($y + $h).' '.$this->num($x).','.$this->num($cy);
            $parts[] = '<polygon points="'.$points.'" fill="#ffffff" stroke="#000000" stroke-width="1.8"'.$dashed.'/>';
        } elseif ($shapeType === 'text') {
            $fill = $this->styleValue($style, 'fillColor');
            if ($fill !== null && strtolower($fill) !== 'none') {
                $parts[] = '<rect x="'.$this->num($x).'" y="'.$this->num($y).'" width="'.$this->num($w).'" height="'.$this->num($h).'" fill="#ffffff" stroke="none"/>';
            }
        } else {
            $strokeWidth = $shape['id'] === 'panel' || str_starts_with($shape['id'], 'panel_')
                ? 3
                : (str_starts_with($shape['id'], 'logical_note') ? 1.5 : 2.5);
            if ($shape['id'] === 'logical_note') {
                $strokeWidth = 1.5;
            }
            $dashed = $shape['id'] === 'logical_note' || $this->isDashed($style) ? ' stroke-dasharray="8 5"' : '';
            $parts[] = '<rect x="'.$this->num($x).'" y="'.$this->num($y).'" width="'.$this->num($w).'" height="'.$this->num($h).'" fill="#ffffff" stroke="#000000" stroke-width="'.$strokeWidth.'"'.$dashed.'/>';
        }

        $label = $shape['value'];
        if ($label !== '') {
            $parts[] = $this->renderText($label, $shape, $cx, $cy);
        }

        return implode("\n", $parts);
    }

    private function renderText(string $label, array $shape, float $cx, float $cy): string
    {
        $style = $shape['style'];
        $lines = $this->labelLines($label);
        $fontSize = (float) ($this->styleValue($style, 'fontSize') ?? 12);
        $fontStyle = (int) ($this->styleValue($style, 'fontStyle') ?? 0);
        $align = $this->styleValue($style, 'align') ?? 'center';
        $verticalAlign = $this->styleValue($style, 'verticalAlign') ?? 'middle';
        $lineHeight = $fontSize * 1.2;
        $count = max(1, count($lines));

        $isLeft = $align === 'left';
        $textX = $isLeft ? $shape['geometry']['x'] + ($shape['id'] === 'logical_note' ? 8 : 0) : $cx;

        if ($verticalAlign === 'top') {
            $firstY = $shape['geometry']['y'] + $fontSize;
        } else {
            $firstY = $cy - (($count - 1) * $lineHeight) / 2 + $fontSize * 0.35;
        }

        $attrs = [
            'x="'.$this->num($textX).'"',
            'y="'.$this->num($firstY).'"',
            'font-family="Helvetica, Arial, sans-serif"',
            'font-size="'.$this->num($fontSize).'"',
            'fill="#000000"',
            'text-anchor="'.($isLeft ? 'start' : 'middle').'"',
        ];
        if (($fontStyle & 1) === 1) {
            $attrs[] = 'font-weight="bold"';
        }
        if (($fontStyle & 2) === 2) {
            $attrs[] = 'font-style="italic"';
        }
        if (($fontStyle & 4) === 4) {
            $attrs[] = 'text-decoration="underline"';
        }

        $svg = '<text '.implode(' ', $attrs).'>';
        foreach ($lines as $index => $line) {
            $y = $firstY + $index * $lineHeight;
            $safe = htmlspecialchars($line, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            if ($safe === '') {
                $safe = ' ';
            }
            $svg .= '<tspan x="'.$this->num($textX).'" y="'.$this->num($y).'">'.$safe.'</tspan>';
        }
        $svg .= '</text>';

        return $svg;
    }

    private function renderEdge(DOMElement $cell, array &$edgeLabels): string
    {
        $sourceId = $cell->getAttribute('source');
        $targetId = $cell->getAttribute('target');
        if (! isset($this->shapes[$sourceId], $this->shapes[$targetId])) {
            return '';
        }
        $source = $this->shapes[$sourceId];
        $target = $this->shapes[$targetId];
        $style = $this->properties($cell)['style'];

        $sCenter = $this->center($source);
        $tCenter = $this->center($target);
        $dx = $tCenter[0] - $sCenter[0];
        $dy = $tCenter[1] - $sCenter[1];
        if (abs($dx) < 0.0001 && abs($dy) < 0.0001) {
            return '';
        }

        $start = $this->clipPoint($source, $sCenter[0], $sCenter[1], $dx, $dy);
        $end = $this->clipPoint($target, $tCenter[0], $tCenter[1], -$dx, -$dy);
        $width = (float) ($this->styleValue($style, 'strokeWidth') ?? 1.5);
        $dashed = $this->isDashed($style) ? ' stroke-dasharray="8 5"' : '';

        foreach ($cell->childNodes as $child) {
            if (! $child instanceof DOMElement || $child->tagName !== 'mxCell') {
                continue;
            }
            if ($child->getAttribute('vertex') !== '1' || $child->getAttribute('parent') !== $cell->getAttribute('id')) {
                continue;
            }
            $geometry = $this->geometry($child);
            $relativeX = $geometry === null ? 0.0 : $geometry['x'];
            $labelStyle = $child->getAttribute('style');
            $t = max(0.0, min(1.0, ($relativeX + 1) / 2));
            $edgeLabels[] = [
                'text' => $child->getAttribute('value'),
                'x' => $start[0] + ($end[0] - $start[0]) * $t,
                'y' => $start[1] + ($end[1] - $start[1]) * $t,
                'fontSize' => (float) ($this->styleValue($labelStyle, 'fontSize') ?? 12),
                'fontStyle' => (int) ($this->styleValue($labelStyle, 'fontStyle') ?? 0),
            ];
        }

        return '<line x1="'.$this->num($start[0]).'" y1="'.$this->num($start[1]).'" x2="'.$this->num($end[0]).'" y2="'.$this->num($end[1]).'" stroke="#000000" stroke-width="'.$this->num($width).'"'.$dashed.'/>';
    }

    private function renderEdgeLabel(array $label): string
    {
        $text = (string) $label['text'];
        if ($text === '') {
            return '';
        }
        $fontSize = (float) $label['fontSize'];
        $width = max($fontSize * 1.2, strlen($text) * $fontSize * 0.62 + 8);
        $height = $fontSize + 6;
        $x = $label['x'];
        $y = $label['y'];
        $bold = (($label['fontStyle'] & 1) === 1) ? ' font-weight="bold"' : '';
        $safe = htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<rect x="'.$this->num($x - $width / 2).'" y="'.$this->num($y - $height / 2).'" width="'.$this->num($width).'" height="'.$this->num($height).'" fill="#ffffff" stroke="none"/>'
            .'<text x="'.$this->num($x).'" y="'.$this->num($y + $fontSize * 0.35).'" font-family="Helvetica, Arial, sans-serif" font-size="'.$this->num($fontSize).'" fill="#000000" text-anchor="middle"'.$bold.'>'.$safe.'</text>';
    }

    private function clipPoint(array $shape, float $cx, float $cy, float $dx, float $dy): array
    {
        $geometry = $shape['geometry'];
        $a = $geometry['width'] / 2;
        $b = $geometry['height'] / 2;

        if ($shape['shape'] === 'ellipse') {
            $scale = 1 / sqrt((($dx / $a) ** 2) + (($dy / $b) ** 2));
        } elseif ($shape['shape'] === 'diamond') {
            $scale = 1 / ((abs($dx) / $a) + (abs($dy) / $b));
        } else {
            $scaleX = abs($dx) > 0.0001 ? $a / abs($dx) : INF;
            $scaleY = abs($dy) > 0.0001 ? $b / abs($dy) : INF;
            $scale = min($scaleX, $scaleY);
        }

        return [$cx + $dx * $scale, $cy + $dy * $scale];
    }

    private function center(array $shape): array
    {
        $g = $shape['geometry'];

        return [$g['x'] + $g['width'] / 2, $g['y'] + $g['height'] / 2];
    }

    private function labelLines(string $label): array
    {
        $normalized = preg_replace('/<br\s*\/?>/i', "\n", $label) ?? $label;
        $normalized = strip_tags($normalized);
        $normalized = html_entity_decode($normalized, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return explode("\n", $normalized);
    }

    private function properties(DOMElement $cell): array
    {
        $styleString = $cell->getAttribute('style');
        $props = ['style' => $styleString, 'shape' => 'rect'];
        if (str_starts_with($styleString, 'text;') || str_contains($styleString, ';text;')) {
            $props['shape'] = 'text';
        } elseif (str_contains($styleString, 'ellipse')) {
            $props['shape'] = 'ellipse';
        } elseif (str_contains($styleString, 'rhombus')) {
            $props['shape'] = 'diamond';
        }

        return $props;
    }

    private function geometry(DOMElement $cell): ?array
    {
        foreach ($cell->childNodes as $child) {
            if ($child instanceof DOMElement && $child->tagName === 'mxGeometry') {
                return [
                    'x' => (float) ($child->getAttribute('x') !== '' ? $child->getAttribute('x') : 0),
                    'y' => (float) ($child->getAttribute('y') !== '' ? $child->getAttribute('y') : 0),
                    'width' => (float) ($child->getAttribute('width') !== '' ? $child->getAttribute('width') : 0),
                    'height' => (float) ($child->getAttribute('height') !== '' ? $child->getAttribute('height') : 0),
                ];
            }
        }

        return null;
    }

    private function styleValue(string $style, string $key): ?string
    {
        if (preg_match('/(?:^|;)'.preg_quote($key, '/').'=([^;]*)/', $style, $matches)) {
            return $matches[1];
        }

        return null;
    }

    private function isDashed(string $style): bool
    {
        return preg_match('/(?:^|;)dashed=1(?:;|$)/', $style) === 1;
    }

    private function num(float|int $value): string
    {
        if (abs($value - round($value)) < 0.0001) {
            return (string) (int) round($value);
        }

        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }
}
