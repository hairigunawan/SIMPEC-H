<?php

namespace App\Services\Erd;

use RuntimeException;

class ChenDiagramBuilder
{
    public const PAGE_WIDTH = 1654;

    public const PAGE_HEIGHT = 1169;

    private const HEADER_HEIGHT = 62;

    private const ENTITY_WIDTH = 184;

    private const ENTITY_HEIGHT = 42;

    private const ENTITY_FONT = 12;

    private const ATTR_WIDTH = 150;

    private const ATTR_HEIGHT = 32;

    private const ATTR_FONT = 12;

    private const ATTR_PITCH = 36;

    private const ATTR_COL_GAP = 6;

    private const DIAMOND_WIDTH = 132;

    private const DIAMOND_HEIGHT = 68;

    private const DIAMOND_FONT = 12;

    private const DEFAULT_LAYOUT = [
        'pengguna' => ['x' => 300, 'y' => 370, 'sisi_atribut' => 'left'],
        'lahan' => ['x' => 560, 'y' => 230, 'sisi_atribut' => 'top'],
        'pengajuan_penyewaan' => ['x' => 980, 'y' => 230, 'sisi_atribut' => 'top'],
        'alat_combine_harvester' => ['x' => 1360, 'y' => 230, 'sisi_atribut' => 'top'],
        'transaksi_penyewaan' => ['x' => 800, 'y' => 520, 'sisi_atribut' => 'bottom'],
        'tarif_desa' => ['x' => 200, 'y' => 550, 'sisi_atribut' => 'bottom'],
        'pembayaran' => ['x' => 1140, 'y' => 700, 'sisi_atribut' => 'right'],
        'distribusi_dana' => ['x' => 1378, 'y' => 530, 'sisi_atribut' => 'right'],
        'tutup_hari_kerja' => ['x' => 560, 'y' => 1000, 'sisi_atribut' => 'bottom'],
        'log_aktivitas' => ['x' => 900, 'y' => 1000, 'sisi_atribut' => 'top'],
        'tantangan_reset_password' => ['x' => 1300, 'y' => 1000, 'sisi_atribut' => 'bottom'],
    ];

    private const RELATION_PLACEMENTS = [
        'pengajuan_penyewaan|pengguna|Mengajukan' => ['t' => 0.34, 'offset' => 48],
        'pengajuan_penyewaan|pengguna|Bertugas Pada' => ['t' => 0.34, 'offset' => -48],
        'pengguna|transaksi_penyewaan|Memiliki Tagihan' => ['t' => 0.70, 'offset' => 48],
        'pengguna|transaksi_penyewaan|Menangani' => ['t' => 0.70, 'offset' => -48],
        'distribusi_dana|pengguna|Menerima Bagi Hasil' => ['t' => 0.55, 'offset' => 0],
        'pengguna|tutup_hari_kerja|Mencatat BBM' => ['t' => 0.50, 'offset' => 0],
        'log_aktivitas|pengguna|Mencatat Log' => ['t' => 0.45, 'offset' => 0],
        'pengguna|tantangan_reset_password|Memiliki Tantangan' => ['t' => 0.45, 'offset' => 0],
        'tarif_desa|transaksi_penyewaan|Menggunakan Tarif' => ['t' => 0.30, 'offset' => 10],
        'pengajuan_penyewaan|transaksi_penyewaan|Menghasilkan' => ['t' => 0.52, 'offset' => 0],
        'lahan|transaksi_penyewaan|Berlokasi Di' => ['t' => 0.75, 'offset' => 0],
        'lahan|pengajuan_penyewaan|Menjadi Target' => ['t' => 0.18, 'offset' => -60],
        'pembayaran|transaksi_penyewaan|Dibayar' => ['t' => 0.50, 'offset' => 94],
        'distribusi_dana|transaksi_penyewaan|Dibagi' => ['t' => 0.38, 'offset' => 0],
        'alat_combine_harvester|tutup_hari_kerja|Mencatat BBM' => ['t' => 0.105, 'offset' => 0],
    ];

    private array $vertices = [];

    private array $edges = [];

    private array $instances = [];

    private array $model;

    public function __construct(array $model)
    {
        $this->model = $model;
    }

    public function build(array $schema, array $keterangan, ?string $layoutPath = null): array
    {
        $this->vertices = [];
        $this->edges = [];
        $this->instances = [];

        $loaded = $this->loadLayout($layoutPath);
        $layoutEntities = [];
        $addedTables = [];
        $occupied = [];

        foreach ($loaded as $table => $entry) {
            if (isset($this->model['tables'][$table]) && $this->model['tables'][$table]['diagram']) {
                $layoutEntities[$table] = [
                    'x' => (float) ($entry['x'] ?? 0),
                    'y' => (float) ($entry['y'] ?? 0),
                    'sisi_atribut' => (string) ($entry['sisi_atribut'] ?? (self::DEFAULT_LAYOUT[$table]['sisi_atribut'] ?? 'top')),
                ];
                $occupied[] = [
                    'x' => $layoutEntities[$table]['x'],
                    'y' => $layoutEntities[$table]['y'],
                ];
            }
        }

        foreach ($this->model['domain_tables'] as $table) {
            if (! isset($this->model['tables'][$table])) {
                throw new RuntimeException("Tabel domain tidak dikenal: {$table}");
            }
            if (! isset($layoutEntities[$table])) {
                $default = self::DEFAULT_LAYOUT[$table] ?? null;
                if ($default !== null) {
                    $layoutEntities[$table] = [
                        'x' => (float) $default['x'],
                        'y' => (float) $default['y'],
                        'sisi_atribut' => $default['sisi_atribut'],
                    ];
                } else {
                    $spot = $this->findFreeSpot($occupied);
                    $layoutEntities[$table] = [
                        'x' => (float) $spot[0],
                        'y' => (float) $spot[1],
                        'sisi_atribut' => 'top',
                    ];
                    $addedTables[] = $table;
                }
                $occupied[] = [
                    'x' => $layoutEntities[$table]['x'],
                    'y' => $layoutEntities[$table]['y'],
                ];
            }
        }

        foreach ($this->model['domain_tables'] as $table) {
            $entry = $layoutEntities[$table];
            $this->addInstance($table, $entry['x'], $entry['y'], $entry['sisi_atribut']);
        }

        $grouping = (new ChenRelationGrouper)->group($schema, $this->model);
        $this->buildRelations($grouping['drawn']);
        $this->buildLogicalRelation();
        $this->addHeader($schema, $grouping['drawn'], $grouping['audit']);
        $this->placeEdgeLabels();

        foreach ($this->vertices as &$vertex) {
            $vertex['x'] = round($vertex['x'], 1);
            $vertex['y'] = round($vertex['y'], 1);
        }
        unset($vertex);

        $layout = [
            'halaman' => [
                'lebar' => self::PAGE_WIDTH,
                'tinggi' => self::PAGE_HEIGHT,
                'kertas' => 'A3 landscape',
            ],
            'entitas' => $layoutEntities,
        ];

        return [
            'canvas' => ['w' => self::PAGE_WIDTH, 'h' => self::PAGE_HEIGHT],
            'vertices' => array_values($this->vertices),
            'edges' => array_values($this->edges),
            'instances' => $this->instances,
            'panels' => [],
            'layout' => $layout,
            'layout_added' => $addedTables,
        ];
    }

    private function loadLayout(?string $path): array
    {
        if ($path === null || ! is_file($path)) {
            return [];
        }
        try {
            $decoded = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new RuntimeException('layout.json tidak valid: '.$e->getMessage());
        }
        if (! is_array($decoded) || ! isset($decoded['entitas']) || ! is_array($decoded['entitas'])) {
            throw new RuntimeException('layout.json harus memiliki objek "entitas".');
        }

        $entities = [];
        foreach ($decoded['entitas'] as $table => $entry) {
            if (! is_array($entry) || ! isset($entry['x'], $entry['y'])) {
                continue;
            }
            $entities[(string) $table] = [
                'x' => (float) $entry['x'],
                'y' => (float) $entry['y'],
                'sisi_atribut' => (string) ($entry['sisi_atribut'] ?? 'top'),
            ];
        }

        return $entities;
    }

    private function positionOccupied(array $occupied, float $x, float $y): bool
    {
        foreach ($occupied as $item) {
            if (abs($item['x'] - $x) < 330 && abs($item['y'] - $y) < 260) {
                return true;
            }
        }

        return false;
    }

    private function findFreeSpot(array $occupied): array
    {
        for ($y = 220; $y <= 1040; $y += 130) {
            for ($x = 190; $x <= 1480; $x += 230) {
                if (! $this->positionOccupied($occupied, $x, $y)
                    && $x - 190 >= 0 && $x + 190 <= self::PAGE_WIDTH
                    && $y - 155 >= self::HEADER_HEIGHT && $y + 155 <= self::PAGE_HEIGHT) {
                    return [$x, $y];
                }
            }
        }

        return [190, 1040];
    }

    private function addHeader(array $schema, array $drawn, array $audit): void
    {
        $this->addVertex('header_title', 'title', 24, 10, 1606, 26, 'ERD SIMPEC-H — NOTASI CHEN (SATU HALAMAN A3 LANDSCAPE)', [
            'fontSize' => 18,
            'fontStyle' => 1,
            'align' => 'left',
        ]);

        $lastMigration = $schema['last_migration']['migration'] ?? 'tidak ditemukan';
        $subtitle = 'Database: '.$schema['database'].' | MySQL '.$schema['server_version']
            .' | Dibuat: '.$schema['generated_at']
            .' | Migration terakhir: '.$lastMigration
            .' | '.count($drawn).' belah ketupat relasi, '.count($audit).' FK audit tidak digambar';
        $this->addVertex('header_subtitle', 'title', 24, 36, 1606, 18, $subtitle, [
            'fontSize' => 12,
            'align' => 'left',
        ]);
    }

    private function buildLogicalRelation(): void
    {
        $log = $this->instances['log_aktivitas'];
        $diamondX = 880.0;
        $diamondY = 1086.0;
        $this->addVertex('logical_subjek_logis', 'logical', $diamondX - 66, $diamondY - 34, 132, 68, $this->wrapHtml('Mencatat Subjek (logis)', 16), [
            'fontSize' => 12,
        ]);
        $this->addEdge('edge_logical_log', $log['id'], 'logical_subjek_logis', 'logical', 'logis', 0.0);

        $noteX = 716.0;
        $noteY = 1128.0;
        $this->addVertex('logical_note', 'note', $noteX, $noteY, 380, 26, 'Relasi logis polimorfik: tipe_subjek + id_subjek', [
            'fontSize' => 12,
        ]);
        $this->addEdge('edge_logical_note', 'logical_subjek_logis', 'logical_note', 'logical');
    }

    private function buildRelations(array $groups): void
    {
        foreach ($groups as $group) {
            $source = $this->instances[$group['source_table']];
            $target = $this->instances[$group['target_table']];
            $dx = $target['x'] - $source['x'];
            $dy = $target['y'] - $source['y'];
            $length = sqrt(($dx ** 2) + ($dy ** 2));
            if ($length < 1.0) {
                throw new RuntimeException('Dua entitas berada pada titik yang sama.');
            }
            $pairKey = implode('|', $group['pair']);
            $placementKey = $pairKey.'|'.$group['label'];
            $placement = self::RELATION_PLACEMENTS[$placementKey] ?? ['t' => 0.5, 'offset' => 0];
            $t = (float) $placement['t'];
            $offset = (float) $placement['offset'];
            $baseX = $source['x'] + $dx * $t;
            $baseY = $source['y'] + $dy * $t;
            $perpX = -$dy / $length;
            $perpY = $dx / $length;
            $diamondX = $baseX + $perpX * $offset;
            $diamondY = $baseY + $perpY * $offset;

            $diamondId = $group['id'];
            $this->addVertex($diamondId, 'relation', $diamondX - self::DIAMOND_WIDTH / 2, $diamondY - self::DIAMOND_HEIGHT / 2, self::DIAMOND_WIDTH, self::DIAMOND_HEIGHT, $this->wrapHtml($group['label'], 19), [
                'fontSize' => self::DIAMOND_FONT,
            ]);

            $this->addEdge('edge_'.$diamondId.'_source', $source['id'], $diamondId, 'relation', $group['source_cardinality'], -0.55);
            $this->addEdge('edge_'.$diamondId.'_target', $diamondId, $target['id'], 'relation', $group['target_cardinality'], 0.55);
        }
    }

    private function addInstance(string $table, float $x, float $y, string $attrsSide): void
    {
        if (! isset($this->model['tables'][$table])) {
            throw new RuntimeException("Tabel tidak dikenal pada layout ERD: {$table}");
        }

        $entityId = 'ent_'.$table;
        $this->addVertex($entityId, 'entity', $x - self::ENTITY_WIDTH / 2, $y - self::ENTITY_HEIGHT / 2, self::ENTITY_WIDTH, self::ENTITY_HEIGHT, $table, [
            'fontSize' => self::ENTITY_FONT,
            'fontStyle' => 1,
        ]);
        $this->instances[$table] = [
            'id' => $entityId,
            'table' => $table,
            'x' => $x,
            'y' => $y,
            'w' => self::ENTITY_WIDTH,
            'h' => self::ENTITY_HEIGHT,
        ];

        $columns = $this->model['tables'][$table]['diagram_columns'];
        $positions = $this->attributePositions($x, $y, $attrsSide, count($columns));
        foreach (array_values($columns) as $index => $columnName) {
            $column = $this->model['tables'][$table]['columns'][$columnName];
            $attrId = 'attr_'.$table.'_'.$columnName;
            [$cx, $cy] = $positions[$index];
            $this->addVertex($attrId, 'attribute', $cx - self::ATTR_WIDTH / 2, $cy - self::ATTR_HEIGHT / 2, self::ATTR_WIDTH, self::ATTR_HEIGHT, $columnName, [
                'fontSize' => self::ATTR_FONT,
                'fontStyle' => $column['is_pk'] ? 4 : 0,
                'dashed' => $column['derived_business'],
            ]);
            $this->addEdge('edge_attr_'.$table.'_'.$columnName, $entityId, $attrId, 'attribute');
        }
    }

    private function attributePositions(float $x, float $y, string $side, int $count): array
    {
        $positions = [];
        if (in_array($side, ['left', 'right'], true)) {
            $direction = $side === 'left' ? -1 : 1;
            $cx = $x + $direction * (self::ENTITY_WIDTH / 2 + 24 + self::ATTR_WIDTH / 2);
            for ($i = 0; $i < $count; $i++) {
                $cy = $y + ($i - ($count - 1) / 2) * self::ATTR_PITCH;
                $positions[] = [$cx, $cy];
            }

            return $positions;
        }

        $direction = $side === 'top' ? -1 : 1;
        $clusterHeight = self::ATTR_HEIGHT + 2 * self::ATTR_PITCH;
        $cyCenter = $y + $direction * (self::ENTITY_HEIGHT / 2 + 22 + $clusterHeight / 2);
        $rows = 3;
        $columns = 2;
        for ($i = 0; $i < $count; $i++) {
            $row = intdiv($i, $columns);
            $col = $i % $columns;
            $cx = $x + ($col - ($columns - 1) / 2) * (self::ATTR_WIDTH + self::ATTR_COL_GAP);
            $cy = $cyCenter + ($row - ($rows - 1) / 2) * self::ATTR_PITCH;
            $positions[] = [$cx, $cy];
        }

        return $positions;
    }

    private function addVertex(string $id, string $kind, float $x, float $y, float $w, float $h, string $label, array $options = []): void
    {
        $this->vertices[$id] = [
            'id' => $id,
            'kind' => $kind,
            'x' => $x,
            'y' => $y,
            'w' => $w,
            'h' => $h,
            'label' => $label,
            'fontSize' => $options['fontSize'] ?? 12,
            'fontStyle' => $options['fontStyle'] ?? 0,
            'align' => $options['align'] ?? 'center',
            'verticalAlign' => $options['verticalAlign'] ?? 'middle',
            'dashed' => $options['dashed'] ?? false,
        ];
    }

    private function addEdge(string $id, string $source, string $target, string $kind, ?string $label = null, ?float $labelX = null): void
    {
        $this->edges[] = [
            'id' => $id,
            'source' => $source,
            'target' => $target,
            'kind' => $kind,
            'label' => $label,
            'label_x' => $labelX,
        ];
    }

    private function placeEdgeLabels(): void
    {
        $shapes = array_values(array_filter(
            $this->vertices,
            fn (array $vertex): bool => in_array($vertex['kind'], ['entity', 'attribute', 'relation', 'logical', 'note', 'title'], true)
        ));
        $placed = [];
        $fontSize = 12.0;

        foreach ($this->edges as &$edge) {
            $label = $edge['label'];
            if ($label === null || $label === '') {
                continue;
            }
            $source = $this->vertices[$edge['source']] ?? null;
            $target = $this->vertices[$edge['target']] ?? null;
            if ($source === null || $target === null) {
                continue;
            }
            $sx = $source['x'] + $source['w'] / 2;
            $sy = $source['y'] + $source['h'] / 2;
            $tx = $target['x'] + $target['w'] / 2;
            $ty = $target['y'] + $target['h'] / 2;
            $dx = $tx - $sx;
            $dy = $ty - $sy;
            if (abs($dx) < 0.0001 && abs($dy) < 0.0001) {
                continue;
            }
            $start = $this->clipLabelPoint($source, $sx, $sy, $dx, $dy);
            $end = $this->clipLabelPoint($target, $tx, $ty, -$dx, -$dy);
            $text = html_entity_decode(strip_tags(str_replace('<br>', ' ', (string) $label)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $width = max($fontSize * 1.2, strlen($text) * $fontSize * 0.62 + 8);
            $height = $fontSize + 6;
            $baseT = max(0.06, min(0.94, (((float) ($edge['label_x'] ?? 0)) + 1) / 2));
            $candidates = [];
            for ($i = 0; $i <= 44; $i++) {
                $candidates[] = 0.08 + $i * 0.02;
            }
            usort($candidates, fn (float $a, float $b): int => abs($a - $baseT) <=> abs($b - $baseT));
            $bestT = $baseT;
            $bestScore = PHP_INT_MAX;
            foreach ($candidates as $t) {
                $cx = $start[0] + ($end[0] - $start[0]) * $t;
                $cy = $start[1] + ($end[1] - $start[1]) * $t;
                $box = ['x' => $cx - $width / 2, 'y' => $cy - $height / 2, 'w' => $width, 'h' => $height];
                if ($box['x'] < 2 || $box['y'] < 2 || self::PAGE_WIDTH - 2 < $box['x'] + $width || self::PAGE_HEIGHT - 2 < $box['y'] + $height) {
                    continue;
                }
                $score = 0;
                foreach ($shapes as $shape) {
                    if ($this->boxesOverlap($box, $shape, 2.0)) {
                        $score += 10;
                    }
                }
                foreach ($placed as $placedBox) {
                    if ($this->boxesOverlap($box, $placedBox, 1.0)) {
                        $score += 5;
                    }
                }
                if ($score < $bestScore) {
                    $bestScore = $score;
                    $bestT = $t;
                }
                if ($score === 0) {
                    break;
                }
            }
            $edge['label_x'] = round(2 * $bestT - 1, 3);
            $cx = $start[0] + ($end[0] - $start[0]) * $bestT;
            $cy = $start[1] + ($end[1] - $start[1]) * $bestT;
            $placed[] = ['x' => $cx - $width / 2, 'y' => $cy - $height / 2, 'w' => $width, 'h' => $height];
        }
        unset($edge);
    }

    private function clipLabelPoint(array $shape, float $cx, float $cy, float $dx, float $dy): array
    {
        $a = $shape['w'] / 2;
        $b = $shape['h'] / 2;
        if ($shape['kind'] === 'attribute') {
            $scale = 1 / sqrt((($dx / $a) ** 2) + (($dy / $b) ** 2));
        } elseif (in_array($shape['kind'], ['relation', 'logical'], true)) {
            $scale = 1 / ((abs($dx) / $a) + (abs($dy) / $b));
        } else {
            $scaleX = abs($dx) > 0.0001 ? $a / abs($dx) : INF;
            $scaleY = abs($dy) > 0.0001 ? $b / abs($dy) : INF;
            $scale = min($scaleX, $scaleY);
        }

        return [$cx + $dx * $scale, $cy + $dy * $scale];
    }

    private function boxesOverlap(array $a, array $b, float $pad = 0.0): bool
    {
        $left = max($a['x'], $b['x'] - $pad);
        $top = max($a['y'], $b['y'] - $pad);
        $right = min($a['x'] + $a['w'], $b['x'] + $b['w'] + $pad);
        $bottom = min($a['y'] + $a['h'], $b['y'] + $b['h'] + $pad);

        return $right - $left > 0.5 && $bottom - $top > 0.5;
    }

    private function wrapHtml(string $text, int $maxChars): string
    {
        $words = preg_split('/\s+/', trim($text)) ?: [];
        $lines = [];
        $current = '';
        foreach ($words as $word) {
            $candidate = $current === '' ? $word : $current.' '.$word;
            if (strlen($candidate) <= $maxChars || $current === '') {
                $current = $candidate;
            } else {
                $lines[] = $current;
                $current = $word;
            }
        }
        if ($current !== '') {
            $lines[] = $current;
        }

        return implode('<br>', $lines);
    }
}
