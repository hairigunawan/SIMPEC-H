<?php

namespace App\Console\Commands;

use App\Services\Erd\ChenDiagramBuilder;
use App\Services\Erd\ChenRelationGrouper;
use App\Services\Erd\DocumentationRenderer;
use App\Services\Erd\DrawioExporter;
use App\Services\Erd\DrawioSvgRenderer;
use App\Services\Erd\ErdModelBuilder;
use App\Services\Erd\PngExporter;
use App\Services\Erd\SchemaReader;
use DOMDocument;
use DOMElement;
use Illuminate\Console\Command;

class ErdGenerateCommand extends Command
{
    protected $signature = 'erd:generate
                            {--output=docs/erd : Folder output ERD}
                            {--no-render : Lewati render PNG/SVG}';

    protected $description = 'Menghasilkan ERD Chen satu halaman A3 landscape (Draw.io, PNG, SVG) dan dokumentasi dari information_schema secara read-only';

    public function handle(
        SchemaReader $schemaReader,
        ErdModelBuilder $modelBuilder,
        DrawioExporter $drawioExporter,
        DrawioSvgRenderer $svgRenderer,
        PngExporter $pngExporter,
        DocumentationRenderer $documentation
    ): int {
        $outputOption = (string) $this->option('output');
        $outputDir = str_starts_with($outputOption, DIRECTORY_SEPARATOR) || preg_match('/^[A-Za-z]:[\\\\\\/]/', $outputOption) === 1
            ? $outputOption
            : base_path($outputOption);
        if (! is_dir($outputDir) && ! mkdir($outputDir, 0775, true) && ! is_dir($outputDir)) {
            $this->error("Tidak dapat membuat folder output: {$outputDir}");

            return self::FAILURE;
        }

        $keteranganPath = $outputDir.'/keterangan.json';
        if (! is_file($keteranganPath)) {
            $keteranganPath = base_path('docs/erd/keterangan.json');
        }
        if (! is_file($keteranganPath)) {
            $this->error('File keterangan tidak ditemukan.');

            return self::FAILURE;
        }

        try {
            $keterangan = json_decode((string) file_get_contents($keteranganPath), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            $this->error('keterangan.json tidak valid: '.$e->getMessage());

            return self::FAILURE;
        }

        $layoutPath = $outputDir.'/layout.json';
        try {
            $schema = $schemaReader->read();
            $model = $modelBuilder->build($schema, $keterangan);
            $scene = (new ChenDiagramBuilder($model))->build($schema, $keterangan, $layoutPath);
            $grouping = (new ChenRelationGrouper)->group($schema, $model);
            $drawioXml = $drawioExporter->export($scene);
        } catch (\Throwable $e) {
            $this->error('Gagal menyiapkan ERD: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->write($layoutPath, json_encode($scene['layout'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n");

        $this->line("Database: {$schema['database']} (MySQL {$schema['server_version']})");
        $this->line('Tabel: '.count($schema['tables']).', kolom: '.$this->countColumns($schema).', FK: '.count($schema['foreign_keys']));
        if ($schema['last_migration'] !== null) {
            $this->line("Migration terakhir: {$schema['last_migration']['migration']} (batch {$schema['last_migration']['batch']})");
        }
        $this->line('Diagram: '.count($model['domain_tables']).' tabel domain, '.count($scene['instances']).' instance, '.count($scene['edges']).' garis, '.count($grouping['drawn']).' belah ketupat relasi, '.count($grouping['audit']).' FK audit.');

        foreach ($model['missing_tables'] as $item) {
            $this->warn("Tabel tanpa keterangan: {$item}");
        }
        foreach ($model['missing_columns'] as $item) {
            $this->warn("Kolom tanpa keterangan: {$item}");
        }
        foreach ($model['unknown_penting'] as $item) {
            $this->warn("Kolom penting tidak ada di database: {$item}");
        }
        foreach ($model['missing_relation_names'] as $item) {
            $this->warn("Nama relasi belum diisi: {$item}");
        }
        foreach ($model['unknown_tables'] as $item) {
            $this->warn("Tabel keterangan tidak ada di database: {$item}");
        }
        foreach ($model['unknown_columns'] as $item) {
            $this->warn("Kolom keterangan tidak ada di database: {$item}");
        }
        foreach ($model['invalid_logical'] as $item) {
            $this->warn("Relasi logis tidak valid: {$item}");
        }
        foreach ($scene['layout_added'] as $table) {
            $this->warn("Tabel baru perlu ditata (diletakkan di area kosong): {$table}");
        }

        $drawioPath = $outputDir.'/erd.drawio';
        $svgPath = $outputDir.'/erd.svg';
        $pngPath = $outputDir.'/erd.png';
        $this->write($drawioPath, $drawioXml);
        $this->write($outputDir.'/kamus-data.md', $documentation->renderKamus($schema, $model, $keterangan));

        $render = ['enabled' => ! $this->option('no-render'), 'png' => null, 'svg' => false];
        if ($render['enabled']) {
            try {
                $svg = $svgRenderer->render($drawioXml);
                $this->write($svgPath, $svg);
                $render['svg'] = true;
                $render['png'] = $pngExporter->export($svgPath, $pngPath);
                $this->line('Render: PNG '.$render['png']['width'].'x'.$render['png']['height'].' ('.round($render['png']['bytes'] / 1048576, 2).' MB, skala '.$render['png']['scale'].', '.$render['png']['browser'].')');
            } catch (\Throwable $e) {
                $this->warn('Render PNG/SVG gagal: '.$e->getMessage());
            }
        } else {
            $this->line('Render PNG/SVG dilewati (--no-render).');
        }

        $daftarBase = $documentation->renderDaftar($schema, $model, $keterangan);
        $verification = $this->verify($schema, $model, $scene, $grouping, $drawioXml, $outputDir, $render, $daftarBase);
        $daftar = $daftarBase."\n".$this->renderVerification($verification, $render, $schema, $model, $scene, $grouping);
        $this->write($outputDir.'/daftar-entitas-relasi.md', $daftar);

        $this->newLine();
        $this->line('Verifikasi:');
        foreach ($verification as $item) {
            $this->line(($item['ok'] ? '  [OK]   ' : '  [GAGAL] ').$item['label'].' — '.$item['detail']);
        }

        $failed = count(array_filter($verification, fn (array $item): bool => ! $item['ok']));
        $this->newLine();
        $this->line($failed === 0 ? 'Selesai: semua pemeriksaan lolos.' : "Selesai dengan {$failed} pemeriksaan gagal.");

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }

    private function verify(array $schema, array $model, array $scene, array $grouping, string $drawioXml, string $outputDir, array $render, string $daftarBase): array
    {
        $results = [];
        $add = function (string $label, bool $ok, string $detail) use (&$results): void {
            $results[] = ['label' => $label, 'ok' => $ok, 'detail' => $detail];
        };

        $totalColumns = $this->countColumns($schema);
        $add('Jumlah tabel dan kolom', count($schema['tables']) === 19 && count($model['domain_tables']) === 11 && count($model['technical_tables']) === 8 && $totalColumns === 223 && $model['domain_column_count'] === 181 && $model['technical_column_count'] === 42,
            count($schema['tables']).' tabel (domain '.count($model['domain_tables']).', teknis '.count($model['technical_tables']).'), '.$totalColumns.' kolom (domain '.$model['domain_column_count'].', teknis '.$model['technical_column_count'].')');

        $missingMeta = array_merge($model['missing_tables'], $model['missing_columns'], $model['unknown_penting'], $model['unknown_tables'], $model['unknown_columns'], $model['missing_relation_names'], $model['invalid_logical']);
        $add('Keterangan lengkap dan valid', $missingMeta === [], $missingMeta === [] ? 'semua tabel/kolom/FK/relasi logis memiliki keterangan' : implode('; ', array_slice($missingMeta, 0, 8)));

        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $xmlValid = $dom->loadXML($drawioXml, LIBXML_NONET);
        $xmlErrors = libxml_get_errors();
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $diagramCount = $xmlValid ? $dom->getElementsByTagName('diagram')->length : 0;
        $modelCount = $xmlValid ? $dom->getElementsByTagName('mxGraphModel')->length : 0;
        $pageWidth = 0.0;
        $pageHeight = 0.0;
        if ($xmlValid && $modelCount === 1) {
            $mx = $dom->getElementsByTagName('mxGraphModel')->item(0);
            if ($mx instanceof DOMElement) {
                $pageWidth = (float) $mx->getAttribute('pageWidth');
                $pageHeight = (float) $mx->getAttribute('pageHeight');
            }
        }
        $paperOk = abs($pageWidth - ChenDiagramBuilder::PAGE_WIDTH) < 0.1 && abs($pageHeight - ChenDiagramBuilder::PAGE_HEIGHT) < 0.1;
        $add('XML Draw.io valid, satu halaman A3 landscape', $xmlValid && $diagramCount === 1 && $modelCount === 1 && $paperOk,
            $xmlValid ? "{$diagramCount} diagram, {$modelCount} mxGraphModel, kertas {$pageWidth}x{$pageHeight}" : 'XML tidak valid: '.implode('; ', array_map(fn ($e): string => trim($e->message), array_slice($xmlErrors, 0, 3))));

        $xmlCheck = $this->inspectXml($dom, $xmlValid, $scene);
        $add('Referensi vertex/edge/label XML utuh', $xmlCheck['ok'], $xmlCheck['detail']);

        $drawn = $grouping['drawn'];
        $audit = $grouping['audit'];
        $allFks = $schema['foreign_keys'];
        $coveredKeys = [];
        $drawnFkCount = 0;
        $penggunaGroups = 0;
        foreach ($drawn as $group) {
            foreach ($group['fks'] as $fk) {
                $coveredKeys[] = $fk['table'].'.'.$fk['column'];
                $drawnFkCount++;
            }
            if (in_array('pengguna', $group['pair'], true)) {
                $penggunaGroups++;
            }
        }
        foreach ($audit as $fk) {
            $coveredKeys[] = $fk['table'].'.'.$fk['column'];
        }
        $allCovered = count($coveredKeys) === count($allFks) && count(array_unique($coveredKeys)) === count($allFks);
        $add('Setiap FK terdaftar sekali: relasi diagram atau audit', $allCovered && count($allFks) === 30 && count($audit) === 6 && count($drawn) === 18 && $drawnFkCount === 24 && $penggunaGroups === 9,
            count($allFks).' FK = '.$drawnFkCount.' FK pada '.count($drawn).' belah ketupat + '.count($audit).' FK audit; relasi pengguna '.$penggunaGroups.(! $allCovered ? '; cakupan tidak tepat' : ''));

        $relationVertexIds = [];
        foreach ($scene['vertices'] as $vertex) {
            if ($vertex['kind'] === 'relation') {
                $relationVertexIds[] = $vertex['id'];
            }
        }
        $expectedIds = array_map(fn (array $group): string => $group['id'], $drawn);
        sort($relationVertexIds);
        sort($expectedIds);
        $add('Satu belah ketupat per kelompok relasi', $relationVertexIds === $expectedIds && count($relationVertexIds) === count($drawn),
            count($relationVertexIds).' belah ketupat sesuai '.count($drawn).' kelompok relasi'.($relationVertexIds !== $expectedIds ? '; tidak cocok' : ''));

        $edgesByVertex = [];
        $relationEdges = 0;
        $relationLabelCount = 0;
        $badCardinalities = [];
        foreach ($scene['edges'] as $edge) {
            $edgesByVertex[$edge['source']][] = $edge;
            $edgesByVertex[$edge['target']][] = $edge;
            if ($edge['kind'] === 'relation') {
                $relationEdges++;
                if (! in_array($edge['label'], ['1', 'N'], true)) {
                    $badCardinalities[] = $edge['id'];
                } else {
                    $relationLabelCount++;
                }
            }
        }
        $badRelations = [];
        foreach ($drawn as $group) {
            $connected = array_values(array_filter($edgesByVertex[$group['id']] ?? [], fn (array $edge): bool => $edge['kind'] === 'relation'));
            if (count($connected) !== 2) {
                $badRelations[] = $group['id'].' ('.count($connected).' garis)';

                continue;
            }
            $labels = array_map(fn (array $edge): string => (string) $edge['label'], $connected);
            sort($labels);
            $expected = [$group['source_cardinality'], $group['target_cardinality']];
            sort($expected);
            if ($labels !== $expected) {
                $badRelations[] = $group['id'].' (label '.implode('/', $labels).' != '.implode('/', $expected).')';
            }
        }
        $floatingCards = array_filter($scene['vertices'], fn (array $vertex): bool => $vertex['kind'] === 'cardinality');
        $add('Kardinalitas 1/N memakai edgeLabel pada garis relasi', $badRelations === [] && $badCardinalities === [] && $floatingCards === [] && $relationEdges === 2 * count($drawn) && $relationLabelCount === $relationEdges,
            $relationEdges.' garis relasi, '.$relationLabelCount.' label kardinalitas, '.count($floatingCards).' label mengambang'.($badRelations !== [] ? '; bermasalah: '.implode(', ', array_slice($badRelations, 0, 4)) : ''));

        $attrProblems = [];
        $fkAttrDrawn = [];
        $hiddenDrawn = [];
        $derivedNotDashed = [];
        $attributeCount = 0;
        $vertexById = [];
        foreach ($scene['vertices'] as $vertex) {
            $vertexById[$vertex['id']] = $vertex;
        }
        foreach ($scene['instances'] as $key => $instance) {
            $table = $instance['table'];
            $columns = $model['tables'][$table]['diagram_columns'];
            $nonPk = 0;
            foreach ($columns as $columnName) {
                if (! ($model['tables'][$table]['columns'][$columnName]['is_pk'] ?? false)) {
                    $nonPk++;
                }
            }
            if (count($columns) > 6 || $nonPk > 5) {
                $attrProblems[] = $table.' melebihi PK + 5 atribut ('.count($columns).' kolom)';
            }
            if ($columns === []) {
                $attrProblems[] = $table.' tanpa atribut';
            }
            $hasPk = false;
            foreach ($columns as $columnName) {
                $attributeCount++;
                $column = $model['tables'][$table]['columns'][$columnName];
                $attrId = 'attr_'.$key.'_'.$columnName;
                if (! isset($vertexById[$attrId])) {
                    $attrProblems[] = $attrId.' hilang';

                    continue;
                }
                if ($column['is_fk'] && ! $column['is_pk']) {
                    $fkAttrDrawn[] = $table.'.'.$columnName;
                }
                if ($vertexById[$attrId]['fontSize'] < 12) {
                    $attrProblems[] = $attrId.' huruf < 12 px';
                }
                if ($column['is_pk']) {
                    if ((($vertexById[$attrId]['fontStyle'] & 4) === 4)) {
                        $hasPk = true;
                    } else {
                        $attrProblems[] = $attrId.' PK tidak bergaris bawah';
                    }
                }
                if ($column['derived_business'] && ! $vertexById[$attrId]['dashed']) {
                    $derivedNotDashed[] = $table.'.'.$columnName;
                }
            }
            if (! $hasPk) {
                $attrProblems[] = $table.' tidak memiliki atribut PK bergaris bawah';
            }
            foreach ($model['tables'][$table]['columns'] as $columnName => $column) {
                if ($column['hidden_technical'] && isset($vertexById['attr_'.$key.'_'.$columnName])) {
                    $hiddenDrawn[] = $table.'.'.$columnName;
                }
                if ($column['derived_business'] && ! $column['hidden_technical'] && ! in_array($columnName, $columns, true)) {
                    $derivedNotDashed[] = $table.'.'.$columnName.' tidak digambar';
                }
            }
        }
        $add('Atribut PK + maks 5, elips >= 12 px, PK bergaris bawah', $attrProblems === [] && $attributeCount === 65,
            $attributeCount.' atribut pada '.count($scene['instances']).' entitas'.($attrProblems !== [] ? '; masalah: '.implode('; ', array_slice($attrProblems, 0, 5)) : ''));
        $add('FK tidak digambar sebagai atribut', $fkAttrDrawn === [], $fkAttrDrawn === [] ? 'tidak ada kolom FK yang tampil sebagai atribut' : implode(', ', array_unique($fkAttrDrawn)));
        $add('Kolom teknis disembunyikan, turunan bisnis putus-putus', $hiddenDrawn === [] && $derivedNotDashed === [] && count($model['hidden_technical_columns']) === 2,
            'teknis: '.implode(', ', $model['hidden_technical_columns']).'; turunan bisnis: tarif_desa.bagian_kas_desa'.($hiddenDrawn !== [] ? '; bocor: '.implode(', ', $hiddenDrawn) : '').($derivedNotDashed !== [] ? '; tidak putus-putus: '.implode(', ', $derivedNotDashed) : ''));

        $logicalVertices = array_values(array_filter($scene['vertices'], fn (array $vertex): bool => $vertex['kind'] === 'logical'));
        $noteVertices = array_values(array_filter($scene['vertices'], fn (array $vertex): bool => $vertex['kind'] === 'note'));
        $logicalEdges = array_values(array_filter($scene['edges'], fn (array $edge): bool => $edge['kind'] === 'logical'));
        $logicalEdgeLabel = array_values(array_filter($logicalEdges, fn (array $edge): bool => ($edge['label'] ?? null) === 'logis'));
        $add('Relasi logis polimorfik digambar terpisah', count($logicalVertices) === 1 && count($noteVertices) === 1 && count($logicalEdges) === 2 && count($logicalEdgeLabel) === 1,
            count($logicalVertices).' diamond logis, '.count($logicalEdges).' garis putus-putus, '.count($noteVertices).' kotak catatan, '.count($logicalEdgeLabel).' edgeLabel logis');

        $panelVertices = array_values(array_filter($scene['vertices'], fn (array $vertex): bool => $vertex['kind'] === 'panel'));
        $instanceTables = array_values(array_map(fn (array $instance): string => $instance['table'], $scene['instances']));
        $expectedTables = $model['domain_tables'];
        sort($instanceTables);
        sort($expectedTables);
        $singleEntityOk = $panelVertices === [] && $instanceTables === $expectedTables && count(array_unique($instanceTables)) === count($expectedTables);
        $add('Setiap entitas tampil satu kali dalam satu diagram', $singleEntityOk,
            count($scene['instances']).' entitas unik dari '.count($expectedTables).' tabel domain; '.count($panelVertices).' panel terpisah');

        $outside = [];
        foreach ($scene['vertices'] as $vertex) {
            if ($vertex['x'] < -0.1 || $vertex['y'] < -0.1 || $scene['canvas']['w'] + 0.1 < $vertex['x'] + $vertex['w'] || $scene['canvas']['h'] + 0.1 < $vertex['y'] + $vertex['h']) {
                $outside[] = $vertex['id'];
            }
        }
        $add('Semua objek berada di dalam halaman', $outside === [], $scene['canvas']['w'].'x'.$scene['canvas']['h'].($outside !== [] ? '; keluar: '.implode(', ', $outside) : ''));

        $overlaps = $this->findShapeOverlaps($scene);
        $add('Tidak ada tumpang tindih bentuk', $overlaps === [], $overlaps === [] ? 'tidak ada overlap pada bentuk entitas/atribut/relasi/catatan' : 'overlap: '.implode('; ', array_slice($overlaps, 0, 8)));

        $through = $this->findEdgesThroughEntities($scene);
        $segments = $this->edgeSegments($scene);
        $crossings = $this->countSegmentCrossings($segments);
        $add('Tidak ada garis menembus kotak entitas lain', $through === [],
            $through === [] ? '0 garis menembus kotak entitas lain' : count($through).' garis: '.implode('; ', array_slice($through, 0, 8)));
        $add('Jumlah garis berpotongan', true, $crossings.' persilangan antargaris dari '.count($segments).' segmen garis');

        $allKeys = array_map(fn (array $fk): string => $fk['table'].'.'.$fk['column'], $schema['foreign_keys']);
        $missingInDaftar = [];
        foreach ($allKeys as $key) {
            if (! str_contains($daftarBase, $key)) {
                $missingInDaftar[] = $key;
            }
        }
        $auditNoteCount = substr_count($daftarBase, 'relasi audit');
        $add('Daftar relasi memuat semua FK dan menandai audit', $missingInDaftar === [] && $auditNoteCount >= count($audit),
            count($allKeys).' FK diperiksa; '.count($missingInDaftar).' hilang; '.$auditNoteCount.' penanda relasi audit'.($missingInDaftar !== [] ? '; hilang: '.implode(', ', array_slice($missingInDaftar, 0, 6)) : ''));

        $layoutPath = $outputDir.'/layout.json';
        $layoutOk = false;
        $layoutDetail = 'layout.json tidak ada';
        if (is_file($layoutPath)) {
            try {
                $layout = json_decode((string) file_get_contents($layoutPath), true, 512, JSON_THROW_ON_ERROR);
                $entities = $layout['entitas'] ?? [];
                $missingLayout = array_values(array_diff($model['domain_tables'], array_keys($entities)));
                $mismatch = [];
                foreach ($scene['instances'] as $table => $instance) {
                    if (! isset($entities[$table]['x'], $entities[$table]['y'])
                        || abs((float) $entities[$table]['x'] - $instance['x']) > 0.1
                        || abs((float) $entities[$table]['y'] - $instance['y']) > 0.1) {
                        $mismatch[] = $table;
                    }
                }
                $layoutOk = $missingLayout === [] && $mismatch === [];
                $layoutDetail = count($entities).' posisi entitas tersimpan; perlu ditata: '.($scene['layout_added'] === [] ? 'tidak ada' : implode(', ', $scene['layout_added']))
                    .($missingLayout !== [] ? '; belum ada: '.implode(', ', $missingLayout) : '')
                    .($mismatch !== [] ? '; tidak cocok: '.implode(', ', $mismatch) : '');
            } catch (\JsonException $e) {
                $layoutDetail = 'layout.json tidak valid: '.$e->getMessage();
            }
        }
        $add('Posisi entitas tetap tersimpan di layout.json', $layoutOk, $layoutDetail);

        $files = ['erd.drawio', 'kamus-data.md', 'daftar-entitas-relasi.md', 'layout.json'];
        if ($render['enabled'] && $render['svg']) {
            $files[] = 'erd.svg';
        }
        if ($render['enabled'] && is_array($render['png'])) {
            $files[] = 'erd.png';
        }
        $missingFiles = [];
        foreach ($files as $file) {
            $path = $outputDir.'/'.$file;
            if (! is_file($path) || filesize($path) === 0) {
                $missingFiles[] = $file;
            }
        }
        $add('Berkas output tersedia', $missingFiles === [], $missingFiles === [] ? implode(', ', $files) : 'hilang/kosong: '.implode(', ', $missingFiles));

        if ($render['enabled']) {
            $pngOk = is_array($render['png']) && $render['png']['width'] >= 3500 && $render['png']['height'] >= 1000 && is_file($outputDir.'/erd.png');
            $pngDetail = is_array($render['png'])
                ? $render['png']['width'].'x'.$render['png']['height'].' piksel, '.round($render['png']['bytes'] / 1048576, 2).' MB, skala '.$render['png']['scale']
                : 'render gagal';
            $add('PNG resolusi tinggi (lebar >= 3500 px, latar putih)', $pngOk, $pngDetail);
            $svgOk = is_file($outputDir.'/erd.svg') && str_contains((string) file_get_contents($outputDir.'/erd.svg'), '<svg');
            $add('SVG dapat dibentuk', $svgOk, $svgOk ? 'berkas SVG ada dan memiliki elemen svg' : 'SVG tidak valid');
        } else {
            $add('Render PNG/SVG', true, 'dilewati karena --no-render');
        }

        return $results;
    }

    private function inspectXml(DOMDocument $dom, bool $valid, array $scene): array
    {
        if (! $valid) {
            return ['ok' => false, 'detail' => 'XML tidak dapat dibaca'];
        }
        $models = $dom->getElementsByTagName('mxGraphModel');
        if ($models->length !== 1) {
            return ['ok' => false, 'detail' => 'mxGraphModel tidak tunggal'];
        }
        $model = $models->item(0);
        $root = null;
        foreach ($model->childNodes as $child) {
            if ($child instanceof DOMElement && $child->tagName === 'root') {
                $root = $child;
                break;
            }
        }
        if ($root === null) {
            return ['ok' => false, 'detail' => 'elemen root tidak ditemukan'];
        }

        $directVertices = [];
        $directEdges = [];
        $allIds = [];
        $duplicates = [];
        $edgeLabelCells = [];
        foreach ($root->childNodes as $cell) {
            if (! $cell instanceof DOMElement || $cell->tagName !== 'mxCell') {
                continue;
            }
            $id = $cell->getAttribute('id');
            if ($id === '') {
                continue;
            }
            if (isset($allIds[$id])) {
                $duplicates[] = $id;
            }
            $allIds[$id] = true;
            if ($cell->getAttribute('vertex') === '1') {
                $directVertices[$id] = true;
            } elseif ($cell->getAttribute('edge') === '1') {
                $directEdges[$id] = [$cell->getAttribute('source'), $cell->getAttribute('target')];
                foreach ($cell->childNodes as $child) {
                    if (! $child instanceof DOMElement || $child->tagName !== 'mxCell') {
                        continue;
                    }
                    $labelId = $child->getAttribute('id');
                    if ($labelId !== '') {
                        if (isset($allIds[$labelId])) {
                            $duplicates[] = $labelId;
                        }
                        $allIds[$labelId] = true;
                    }
                    if ($child->getAttribute('vertex') === '1') {
                        $edgeLabelCells[$labelId] = [
                            'parent' => $child->getAttribute('parent'),
                            'value' => $child->getAttribute('value'),
                        ];
                    }
                }
            }
        }
        $badEdges = [];
        foreach ($directEdges as $id => [$source, $target]) {
            if (! isset($directVertices[$source]) || ! isset($directVertices[$target])) {
                $badEdges[] = $id;
            }
        }
        $expectedEdgeLabels = [];
        foreach ($scene['edges'] as $edge) {
            if (($edge['label'] ?? null) !== null && ($edge['label'] ?? '') !== '') {
                $expectedEdgeLabels[$edge['id']] = (string) $edge['label'];
            }
        }
        $missingLabels = [];
        $wrongLabels = [];
        $wrongParents = [];
        foreach ($expectedEdgeLabels as $edgeId => $label) {
            $labelId = $edgeId.'_label';
            if (! isset($edgeLabelCells[$labelId])) {
                $missingLabels[] = $labelId;

                continue;
            }
            if ($edgeLabelCells[$labelId]['value'] !== $label) {
                $wrongLabels[] = $labelId;
            }
            if ($edgeLabelCells[$labelId]['parent'] !== $edgeId) {
                $wrongParents[] = $labelId;
            }
        }
        $extraLabels = array_diff(array_keys($edgeLabelCells), array_map(fn (string $edgeId): string => $edgeId.'_label', array_keys($expectedEdgeLabels)));
        $ok = $duplicates === [] && $badEdges === [] && $missingLabels === [] && $wrongLabels === [] && $wrongParents === [] && $extraLabels === []
            && count($directVertices) === count($scene['vertices'])
            && count($directEdges) === count($scene['edges'])
            && count($edgeLabelCells) === count($expectedEdgeLabels);
        $detail = count($directVertices).' vertex, '.count($directEdges).' edge, '.count($edgeLabelCells).' edgeLabel XML';
        if ($duplicates !== []) {
            $detail .= '; id duplikat: '.implode(', ', array_slice($duplicates, 0, 5));
        }
        if ($badEdges !== []) {
            $detail .= '; edge menggantung: '.implode(', ', array_slice($badEdges, 0, 5));
        }
        if ($missingLabels !== []) {
            $detail .= '; edgeLabel hilang: '.implode(', ', array_slice($missingLabels, 0, 5));
        }
        if ($wrongLabels !== [] || $wrongParents !== [] || $extraLabels !== []) {
            $detail .= '; edgeLabel tidak cocok';
        }

        return ['ok' => $ok, 'detail' => $detail];
    }

    private function findShapeOverlaps(array $scene): array
    {
        $shapes = array_values(array_filter($scene['vertices'], fn (array $vertex): bool => in_array($vertex['kind'], ['entity', 'attribute', 'relation', 'logical', 'note'], true)));
        $overlaps = [];
        $count = count($shapes);
        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $a = $shapes[$i];
                $b = $shapes[$j];
                $left = max($a['x'], $b['x']);
                $top = max($a['y'], $b['y']);
                $right = min($a['x'] + $a['w'], $b['x'] + $b['w']);
                $bottom = min($a['y'] + $a['h'], $b['y'] + $b['h']);
                $w = $right - $left;
                $h = $bottom - $top;
                if ($w > 0.5 && $h > 0.5) {
                    $overlaps[] = $a['id'].' x '.$b['id'].' ('.round($w).'x'.round($h).')';
                }
            }
        }

        return $overlaps;
    }

    private function edgeSegments(array $scene): array
    {
        $vertices = [];
        foreach ($scene['vertices'] as $vertex) {
            $vertices[$vertex['id']] = $vertex;
        }
        $segments = [];
        foreach ($scene['edges'] as $edge) {
            if (! isset($vertices[$edge['source']], $vertices[$edge['target']])) {
                continue;
            }
            $source = $vertices[$edge['source']];
            $target = $vertices[$edge['target']];
            $sx = $source['x'] + $source['w'] / 2;
            $sy = $source['y'] + $source['h'] / 2;
            $tx = $target['x'] + $target['w'] / 2;
            $ty = $target['y'] + $target['h'] / 2;
            $dx = $tx - $sx;
            $dy = $ty - $sy;
            if (abs($dx) < 0.0001 && abs($dy) < 0.0001) {
                continue;
            }
            $start = $this->clipPoint($source, $sx, $sy, $dx, $dy);
            $end = $this->clipPoint($target, $tx, $ty, -$dx, -$dy);
            $segments[] = [
                'id' => $edge['id'],
                'source' => $edge['source'],
                'target' => $edge['target'],
                'x1' => $start[0],
                'y1' => $start[1],
                'x2' => $end[0],
                'y2' => $end[1],
            ];
        }

        return $segments;
    }

    private function clipPoint(array $shape, float $cx, float $cy, float $dx, float $dy): array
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

    private function findEdgesThroughEntities(array $scene): array
    {
        $vertices = [];
        $entities = [];
        foreach ($scene['vertices'] as $vertex) {
            $vertices[$vertex['id']] = $vertex;
            if ($vertex['kind'] === 'entity') {
                $entities[$vertex['id']] = $vertex;
            }
        }
        $violations = [];
        foreach ($this->edgeSegments($scene) as $segment) {
            $excluded = [];
            foreach ([$segment['source'], $segment['target']] as $vertexId) {
                if (isset($entities[$vertexId])) {
                    $excluded[$vertexId] = true;
                }
            }
            foreach ($entities as $entityId => $entity) {
                if (isset($excluded[$entityId])) {
                    continue;
                }
                if ($this->segmentIntersectsRect($segment['x1'], $segment['y1'], $segment['x2'], $segment['y2'], $entity['x'] + 2, $entity['y'] + 2, $entity['w'] - 4, $entity['h'] - 4)) {
                    $violations[] = $segment['id'].' x '.$entityId;
                }
            }
        }

        return array_values(array_unique($violations));
    }

    private function segmentIntersectsRect(float $x1, float $y1, float $x2, float $y2, float $rx, float $ry, float $rw, float $rh): bool
    {
        if ($rw <= 0 || $rh <= 0) {
            return false;
        }
        $left = $rx;
        $right = $rx + $rw;
        $top = $ry;
        $bottom = $ry + $rh;
        $dx = $x2 - $x1;
        $dy = $y2 - $y1;
        $p = [-$dx, $dx, -$dy, $dy];
        $q = [$x1 - $left, $right - $x1, $y1 - $top, $bottom - $y1];
        $t0 = 0.0;
        $t1 = 1.0;
        for ($i = 0; $i < 4; $i++) {
            if (abs($p[$i]) < 0.000001) {
                if ($q[$i] < 0) {
                    return false;
                }

                continue;
            }
            $r = $q[$i] / $p[$i];
            if ($p[$i] < 0) {
                if ($r > $t1) {
                    return false;
                }
                if ($r > $t0) {
                    $t0 = $r;
                }
            } else {
                if ($r < $t0) {
                    return false;
                }
                if ($r < $t1) {
                    $t1 = $r;
                }
            }
        }

        return $t0 <= $t1;
    }

    private function countSegmentCrossings(array $segments): int
    {
        $count = 0;
        $n = count($segments);
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $a = $segments[$i];
                $b = $segments[$j];
                $o1 = $this->orient($a['x1'], $a['y1'], $a['x2'], $a['y2'], $b['x1'], $b['y1']);
                $o2 = $this->orient($a['x1'], $a['y1'], $a['x2'], $a['y2'], $b['x2'], $b['y2']);
                $o3 = $this->orient($b['x1'], $b['y1'], $b['x2'], $b['y2'], $a['x1'], $a['y1']);
                $o4 = $this->orient($b['x1'], $b['y1'], $b['x2'], $b['y2'], $a['x2'], $a['y2']);
                if ((($o1 > 0.01 && $o2 < -0.01) || ($o1 < -0.01 && $o2 > 0.01))
                    && (($o3 > 0.01 && $o4 < -0.01) || ($o3 < -0.01 && $o4 > 0.01))) {
                    $count++;
                }
            }
        }

        return $count;
    }

    private function orient(float $ax, float $ay, float $bx, float $by, float $cx, float $cy): float
    {
        return ($bx - $ax) * ($cy - $ay) - ($by - $ay) * ($cx - $ax);
    }

    private function renderVerification(array $verification, array $render, array $schema, array $model, array $scene, array $grouping): string
    {
        $lines = [];
        $lines[] = '## 6. Verifikasi';
        $lines[] = '';
        $lines[] = '| Pemeriksaan | Hasil | Detail |';
        $lines[] = '|---|---|---|';
        $failed = 0;
        foreach ($verification as $item) {
            if (! $item['ok']) {
                $failed++;
            }
            $lines[] = '| '.$this->md($item['label']).' | '.($item['ok'] ? 'lolos' : 'GAGAL').' | '.$this->md($item['detail']).' |';
        }
        $lines[] = '';
        $lines[] = 'Ringkasan: '.($failed === 0 ? 'seluruh pemeriksaan lolos' : "{$failed} pemeriksaan gagal").'; '.count($verification).' butir diperiksa.';
        $lines[] = '';
        $lines[] = '### 6.1 Pasangan tabel — relasi di diagram — FK yang diwakili';
        $lines[] = '';
        $lines[] = '| No | Pasangan tabel | Relasi di diagram | Kardinalitas | FK yang diwakili |';
        $lines[] = '|---:|---|---|---|---|';
        $no = 1;
        foreach ($grouping['drawn'] as $group) {
            $columns = [];
            foreach ($group['fks'] as $fk) {
                $columns[] = '`'.$fk['table'].'.'.$fk['column'].'`';
            }
            $pairName = '`'.$group['pair'][0].'` — `'.$group['pair'][1].'`';
            $lines[] = '| '.$no.' | '.$this->md($pairName).' | '.$this->md($group['label']).' | '.$group['source_cardinality'].' : '.$group['target_cardinality'].' | '.implode(', ', $columns).' |';
            $no++;
        }
        $lines[] = '';
        $lines[] = '### 6.2 Daftar FK audit yang tidak digambar';
        $lines[] = '';
        $lines[] = '| No | FK audit | Target | Keterangan |';
        $lines[] = '|---:|---|---|---|';
        $no = 1;
        foreach ($grouping['audit'] as $fk) {
            $lines[] = '| '.$no.' | `'.$fk['table'].'.'.$fk['column'].'` | `'.$fk['ref_table'].'.'.$fk['ref_column'].'` | relasi audit — tidak digambar di halaman utama; tercatat di daftar relasi |';
            $no++;
        }
        $lines[] = '';
        $lines[] = '## 7. Berkas yang Dihasilkan';
        $lines[] = '';
        $lines[] = '- `erd.drawio` — satu halaman A3 landscape Draw.io, notasi Chen, seluruh objek dapat digeser manual.';
        if ($render['enabled'] && $render['svg']) {
            $lines[] = '- `erd.svg` — hasil render vektor dari XML Draw.io yang sama.';
        }
        if (is_array($render['png'] ?? null)) {
            $lines[] = '- `erd.png` — '.$render['png']['width'].'x'.$render['png']['height'].' piksel, latar putih, skala '.$render['png']['scale'].' dari halaman '.$scene['canvas']['w'].'x'.$scene['canvas']['h'].'.';
        }
        $lines[] = '- `layout.json` — posisi tetap setiap entitas agar `erd:generate` berikutnya tidak mengacak tata letak.';
        $lines[] = '- `kamus-data.md` — kamus seluruh tabel dan kolom.';
        $lines[] = '- `daftar-entitas-relasi.md` — dokumen ini.';
        $lines[] = '- `keterangan.json` — konfigurasi tangan yang menjadi dasar dokumentasi.';
        $lines[] = '';
        $lines[] = 'Catatan verifikasi: jumlah tabel/kolom/FK dihitung dari `information_schema`; diagram diverifikasi dari XML Draw.io dan scene yang sama dengan yang dirender.';
        $lines[] = '';

        return implode("\n", $lines)."\n";
    }

    private function write(string $path, string $content): void
    {
        $dir = dirname($path);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        file_put_contents($path, $content);
    }

    private function countColumns(array $schema): int
    {
        return array_sum(array_map('count', $schema['tables']));
    }

    private function md(string $value): string
    {
        return str_replace(['|', "\r\n", "\n"], ['\|', ' ', ' '], $value);
    }
}
