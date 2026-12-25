<?php

namespace App\Services\Erd;

class ErdModelBuilder
{
    public function build(array $schema, array $keterangan): array
    {
        $metaTables = $keterangan['tabel'] ?? [];
        $relationNames = $keterangan['relasi_nama'] ?? [];

        $missingTables = [];
        $unknownTables = [];
        $missingColumns = [];
        $unknownColumns = [];
        $unknownPenting = [];
        $missingRelationNames = [];
        $invalidLogical = [];
        $hiddenTechnicalColumns = [];

        foreach (array_keys($schema['tables']) as $table) {
            if (! isset($metaTables[$table])) {
                $missingTables[] = $table;
            }
        }
        foreach (array_keys($metaTables) as $table) {
            if (! isset($schema['tables'][$table])) {
                $unknownTables[] = $table;
            }
        }

        $fkByTableColumn = [];
        foreach ($schema['foreign_keys'] as $fk) {
            $fkByTableColumn[$fk['table'].'.'.$fk['column']][] = $fk;
        }

        $tables = [];
        foreach ($schema['tables'] as $table => $definition) {
            $meta = $metaTables[$table] ?? [
                'kelompok' => 'teknis',
                'diagram' => false,
                'fungsi' => 'perlu konfirmasi',
                'penting' => [],
                'kolom' => [],
            ];
            $metaColumns = $meta['kolom'] ?? [];

            foreach (array_keys($metaColumns) as $columnName) {
                $exists = false;
                foreach ($definition as $column) {
                    if ($column['name'] === $columnName) {
                        $exists = true;
                        break;
                    }
                }
                if (! $exists) {
                    $unknownColumns[] = "{$table}.{$columnName}";
                }
            }

            $columns = [];
            foreach ($definition as $column) {
                $name = $column['name'];
                $entry = $metaColumns[$name] ?? null;
                if (! is_array($entry)) {
                    $missingColumns[] = "{$table}.{$name}";
                }

                $tipeKeterangan = is_array($entry) ? ($entry['tipe'] ?? null) : null;
                $diagramFlag = is_array($entry) ? ($entry['diagram'] ?? null) : null;
                $technical = is_array($entry) && (($entry['teknis'] ?? false) === true);
                $hiddenByGeneratedKey = $column['generated'] && str_ends_with($name, '_key');
                $hiddenTechnical = $diagramFlag === false || ($technical && $tipeKeterangan !== 'turunan bisnis') || $hiddenByGeneratedKey;
                $derivedBusiness = ! $hiddenTechnical && (
                    $tipeKeterangan === 'turunan bisnis'
                    || ($column['generated'] && ! $hiddenByGeneratedKey)
                    || (is_array($entry) && ($entry['turunan'] ?? false) === true)
                );

                if ($hiddenTechnical) {
                    $hiddenTechnicalColumns[] = "{$table}.{$name}";
                }

                $status = [];
                if ($hiddenTechnical) {
                    $status[] = 'teknis (disembunyikan dari diagram)';
                } elseif ($derivedBusiness) {
                    $status[] = 'turunan bisnis (elips putus-putus)';
                } elseif ($tipeKeterangan === 'turunan') {
                    $status[] = 'turunan';
                }
                if ($tipeKeterangan === 'deprecated/duplikat') {
                    $status[] = 'deprecated/duplikat';
                }
                if ($status === []) {
                    $status[] = 'normal';
                }
                if ($column['generated']) {
                    $status[] = str_contains($column['extra'], 'STORED') ? 'generated STORED' : 'generated VIRTUAL';
                }

                $rumus = '';
                if (is_array($entry) && isset($entry['rumus']) && $entry['rumus'] !== '') {
                    $rumus = (string) $entry['rumus'];
                } elseif ($column['formula'] !== '') {
                    $rumus = $column['formula'];
                }

                $fkTargets = [];
                foreach ($fkByTableColumn[$table.'.'.$name] ?? [] as $fk) {
                    $fkTargets[] = $fk['ref_table'].'.'.$fk['ref_column'];
                }

                $columns[$name] = $column + [
                    'keterangan' => is_array($entry) ? (string) ($entry['keterangan'] ?? 'perlu konfirmasi') : 'perlu konfirmasi',
                    'tipe_keterangan' => $tipeKeterangan,
                    'status' => implode('; ', $status),
                    'rumus' => $rumus,
                    'catatan' => is_array($entry) ? (string) ($entry['catatan'] ?? '') : '',
                    'is_pk' => $column['key'] === 'PRI',
                    'is_fk' => $fkTargets !== [],
                    'fk_targets' => $fkTargets,
                    'unique_indexes' => $schema['unique_membership'][$table][$name] ?? [],
                    'hidden_technical' => $hiddenTechnical,
                    'derived_business' => $derivedBusiness,
                ];
            }

            $fks = [];
            foreach (array_values(array_filter($schema['foreign_keys'], fn (array $fk): bool => $fk['table'] === $table)) as $fk) {
                $key = $table.'.'.$fk['column'];
                $name = $relationNames[$key] ?? null;
                if ($name === null || $name === '') {
                    $missingRelationNames[] = $key;
                    $name = 'Berhubungan';
                }
                $fk['nama_relasi'] = $name;
                $fk['source_cardinality'] = $fk['unique_single'] ? '1' : 'N';
                $fk['target_cardinality'] = '1';
                $fks[] = $fk;
            }

            $selected = [];
            foreach ($meta['penting'] ?? [] as $columnName) {
                if (! isset($columns[$columnName])) {
                    $unknownPenting[] = "{$table}.{$columnName}";

                    continue;
                }
                if ($columns[$columnName]['hidden_technical']) {
                    continue;
                }
                if (str_contains($columns[$columnName]['status'], 'deprecated/duplikat')) {
                    continue;
                }
                $selected[$columnName] = $columns[$columnName];
            }

            $pkNames = array_values(array_filter(array_keys($columns), fn (string $name): bool => $columns[$name]['is_pk'] && ! $columns[$name]['hidden_technical']));
            foreach ($pkNames as $pkName) {
                if (! isset($selected[$pkName])) {
                    $selected = [$pkName => $columns[$pkName]] + $selected;
                }
            }

            $orderedNames = array_keys($selected);
            $orderedNames = array_merge(
                array_values(array_intersect($orderedNames, $pkNames)),
                array_values(array_diff($orderedNames, $pkNames))
            );

            $truncated = [];
            $limit = 6;
            if (count($orderedNames) > $limit) {
                $keep = array_slice($orderedNames, 0, $limit);
                $derivedNames = array_values(array_filter(
                    array_diff($orderedNames, $keep),
                    fn (string $name): bool => $columns[$name]['derived_business']
                ));
                foreach ($derivedNames as $derivedName) {
                    for ($i = count($keep) - 1; $i >= count($pkNames); $i--) {
                        if (! $columns[$keep[$i]]['derived_business']) {
                            $keep[$i] = $derivedName;

                            break;
                        }
                    }
                }
                $truncated = array_values(array_diff($orderedNames, $keep));
                $orderedNames = $keep;
            }

            $isDomain = (bool) ($meta['diagram'] ?? false) && ($meta['kelompok'] ?? 'teknis') !== 'teknis';

            $tables[$table] = [
                'meta' => $meta,
                'columns' => $columns,
                'fks' => $fks,
                'diagram_columns' => $orderedNames,
                'diagram_truncated' => $truncated,
                'diagram' => $isDomain,
                'is_technical' => ! $isDomain,
            ];
        }

        $domainTables = array_values(array_filter(array_keys($tables), fn (string $table): bool => $tables[$table]['diagram']));
        $technicalTables = array_values(array_filter(array_keys($tables), fn (string $table): bool => ! $tables[$table]['diagram']));

        $logical = [];
        foreach ($keterangan['relasi_logis'] ?? [] as $relation) {
            $from = $relation['dari'] ?? '';
            $to = $relation['ke'] ?? '';
            if (! isset($tables[$from]) || ! isset($tables[$to])) {
                $invalidLogical[] = "{$from} -> {$to}";

                continue;
            }
            if (! isset($tables[$from]['columns']['tipe_subjek']) || ! isset($tables[$from]['columns']['id_subjek'])) {
                $invalidLogical[] = "{$from} tidak memiliki tipe_subjek + id_subjek";

                continue;
            }
            $logical[] = $relation;
        }

        $domainColumnCount = 0;
        $technicalColumnCount = 0;
        foreach ($tables as $table => $data) {
            $count = count($data['columns']);
            if ($data['diagram']) {
                $domainColumnCount += $count;
            } else {
                $technicalColumnCount += $count;
            }
        }

        return [
            'tables' => $tables,
            'domain_tables' => $domainTables,
            'technical_tables' => $technicalTables,
            'domain_column_count' => $domainColumnCount,
            'technical_column_count' => $technicalColumnCount,
            'logical_relations' => $logical,
            'hidden_technical_columns' => $hiddenTechnicalColumns,
            'missing_tables' => $missingTables,
            'missing_columns' => array_values(array_unique($missingColumns)),
            'unknown_tables' => $unknownTables,
            'unknown_columns' => array_values(array_unique($unknownColumns)),
            'unknown_penting' => array_values(array_unique($unknownPenting)),
            'missing_relation_names' => array_values(array_unique($missingRelationNames)),
            'invalid_logical' => $invalidLogical,
        ];
    }
}
