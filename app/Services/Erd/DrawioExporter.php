<?php

namespace App\Services\Erd;

use DOMDocument;

class DrawioExporter
{
    public function export(array $scene): string
    {
        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->formatOutput = true;

        $mxfile = $doc->createElement('mxfile');
        $mxfile->setAttribute('host', 'app.diagrams.net');
        $mxfile->setAttribute('agent', 'SIMPEC-H erd:generate');
        $mxfile->setAttribute('version', '24.7.17');
        $mxfile->setAttribute('type', 'device');
        $doc->appendChild($mxfile);

        $diagram = $doc->createElement('diagram');
        $diagram->setAttribute('id', 'simpec-h-erd-chen');
        $diagram->setAttribute('name', 'ERD SIMPEC-H (Chen)');
        $mxfile->appendChild($diagram);

        $model = $doc->createElement('mxGraphModel');
        $model->setAttribute('dx', '1600');
        $model->setAttribute('dy', '900');
        $model->setAttribute('grid', '1');
        $model->setAttribute('gridSize', '10');
        $model->setAttribute('guides', '1');
        $model->setAttribute('tooltips', '1');
        $model->setAttribute('connect', '1');
        $model->setAttribute('arrows', '1');
        $model->setAttribute('fold', '1');
        $model->setAttribute('page', '1');
        $model->setAttribute('pageScale', '1');
        $model->setAttribute('pageWidth', (string) $scene['canvas']['w']);
        $model->setAttribute('pageHeight', (string) $scene['canvas']['h']);
        $model->setAttribute('math', '0');
        $model->setAttribute('shadow', '0');
        $model->setAttribute('background', '#ffffff');
        $diagram->appendChild($model);

        $root = $doc->createElement('root');
        $model->appendChild($root);

        $rootCell = $doc->createElement('mxCell');
        $rootCell->setAttribute('id', '0');
        $root->appendChild($rootCell);

        $layer = $doc->createElement('mxCell');
        $layer->setAttribute('id', '1');
        $layer->setAttribute('parent', '0');
        $root->appendChild($layer);

        $backgroundKinds = ['panel' => true, 'title' => true, 'group_title' => true];
        foreach ($scene['vertices'] as $vertex) {
            if (isset($backgroundKinds[$vertex['kind']])) {
                $root->appendChild($this->vertexCell($doc, $vertex));
            }
        }

        foreach ($scene['edges'] as $edge) {
            $cell = $doc->createElement('mxCell');
            $cell->setAttribute('id', $edge['id']);
            $cell->setAttribute('value', '');
            $cell->setAttribute('style', $this->edgeStyle($edge['kind']));
            $cell->setAttribute('edge', '1');
            $cell->setAttribute('parent', '1');
            $cell->setAttribute('source', $edge['source']);
            $cell->setAttribute('target', $edge['target']);
            $geometry = $doc->createElement('mxGeometry');
            $geometry->setAttribute('relative', '1');
            $geometry->setAttribute('as', 'geometry');
            $cell->appendChild($geometry);
            if (($edge['label'] ?? null) !== null && ($edge['label'] ?? '') !== '') {
                $labelCell = $doc->createElement('mxCell');
                $labelCell->setAttribute('id', $edge['id'].'_label');
                $labelCell->setAttribute('value', (string) $edge['label']);
                $labelCell->setAttribute('style', 'edgeLabel;html=1;align=center;verticalAlign=middle;resizable=0;points=[];fontSize=12;fontStyle=1;labelBackgroundColor=#ffffff;fontColor=#000000;fontFamily=Helvetica;');
                $labelCell->setAttribute('vertex', '1');
                $labelCell->setAttribute('connectable', '0');
                $labelCell->setAttribute('parent', $edge['id']);
                $labelGeometry = $doc->createElement('mxGeometry');
                $labelGeometry->setAttribute('x', $this->number((float) ($edge['label_x'] ?? 0)));
                $labelGeometry->setAttribute('relative', '1');
                $labelGeometry->setAttribute('as', 'geometry');
                $labelCell->appendChild($labelGeometry);
                $cell->appendChild($labelCell);
            }
            $root->appendChild($cell);
        }

        foreach ($scene['vertices'] as $vertex) {
            if (! isset($backgroundKinds[$vertex['kind']])) {
                $root->appendChild($this->vertexCell($doc, $vertex));
            }
        }

        return $doc->saveXML();
    }

    private function vertexCell(DOMDocument $doc, array $vertex): \DOMElement
    {
        $cell = $doc->createElement('mxCell');
        $cell->setAttribute('id', $vertex['id']);
        $cell->setAttribute('value', $vertex['label']);
        $cell->setAttribute('style', $this->vertexStyle($vertex));
        $cell->setAttribute('vertex', '1');
        $cell->setAttribute('parent', '1');

        $geometry = $doc->createElement('mxGeometry');
        $geometry->setAttribute('x', $this->number($vertex['x']));
        $geometry->setAttribute('y', $this->number($vertex['y']));
        $geometry->setAttribute('width', $this->number($vertex['w']));
        $geometry->setAttribute('height', $this->number($vertex['h']));
        $geometry->setAttribute('as', 'geometry');
        $cell->appendChild($geometry);

        return $cell;
    }

    private function vertexStyle(array $vertex): string
    {
        $font = 'fontSize='.$vertex['fontSize'].';fontColor=#000000;fontFamily=Helvetica;html=1;whiteSpace=wrap;';

        return match ($vertex['kind']) {
            'panel' => 'rounded=0;whiteSpace=wrap;html=1;fillColor=#ffffff;strokeColor=#000000;strokeWidth=3;',
            'title', 'group_title' => 'text;html=1;strokeColor=none;fillColor=none;align='.$vertex['align'].';verticalAlign=middle;fontSize='.$vertex['fontSize'].';fontStyle='.$vertex['fontStyle'].';fontColor=#000000;fontFamily=Helvetica;',
            'entity' => 'rounded=0;whiteSpace=wrap;html=1;fillColor=#ffffff;strokeColor=#000000;strokeWidth=2.5;fontSize='.$vertex['fontSize'].';fontStyle='.$vertex['fontStyle'].';fontColor=#000000;fontFamily=Helvetica;',
            'attribute' => 'ellipse;whiteSpace=wrap;html=1;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1.5;fontSize='.$vertex['fontSize'].';fontStyle='.$vertex['fontStyle'].';fontColor=#000000;fontFamily=Helvetica;'.($vertex['dashed'] ? 'dashed=1;dashPattern=6 4;' : ''),
            'relation' => 'rhombus;whiteSpace=wrap;html=1;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1.8;fontSize='.$vertex['fontSize'].';fontStyle='.$vertex['fontStyle'].';fontColor=#000000;fontFamily=Helvetica;',
            'logical' => 'rhombus;whiteSpace=wrap;html=1;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1.8;dashed=1;dashPattern=8 5;fontSize='.$vertex['fontSize'].';fontStyle='.$vertex['fontStyle'].';fontColor=#000000;fontFamily=Helvetica;',
            'note' => 'rounded=0;whiteSpace=wrap;html=1;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1.5;dashed=1;dashPattern=8 5;fontSize='.$vertex['fontSize'].';align=left;verticalAlign=middle;spacing=8;fontColor=#000000;fontFamily=Helvetica;',
            'cardinality' => 'text;html=1;strokeColor=none;fillColor=#ffffff;align=center;verticalAlign=middle;fontSize='.$vertex['fontSize'].';fontStyle='.$vertex['fontStyle'].';fontColor=#000000;fontFamily=Helvetica;',
            default => 'text;'.$font.'strokeColor=none;fillColor=none;align='.$vertex['align'].';verticalAlign=middle;',
        };
    }

    private function edgeStyle(string $kind): string
    {
        return match ($kind) {
            'relation' => 'endArrow=none;startArrow=none;html=1;rounded=0;strokeColor=#000000;strokeWidth=1.8;edgeStyle=none;',
            'logical' => 'endArrow=none;startArrow=none;html=1;rounded=0;strokeColor=#000000;strokeWidth=1.6;dashed=1;dashPattern=8 5;edgeStyle=none;',
            default => 'endArrow=none;startArrow=none;html=1;rounded=0;strokeColor=#000000;strokeWidth=1.2;edgeStyle=none;',
        };
    }

    private function number(float|int $value): string
    {
        if (abs($value - round($value)) < 0.0001) {
            return (string) (int) round($value);
        }

        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }
}
