<?php

namespace App\Services\Erd;

use Illuminate\Support\Facades\DB;
use PDO;
use RuntimeException;

class SchemaReader
{
    public function read(): array
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();

        if ($driver !== 'mysql' && $driver !== 'mariadb') {
            throw new RuntimeException("ERD generator hanya mendukung MySQL/MariaDB; driver aktif: {$driver}.");
        }

        $pdo = $connection->getPdo();
        $database = $connection->getDatabaseName();

        $tables = $pdo->query(
            "SELECT TABLE_NAME FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = 'BASE TABLE'
             ORDER BY TABLE_NAME"
        )->fetchAll(PDO::FETCH_COLUMN);

        $columnRows = $pdo->query(
            'SELECT TABLE_NAME, COLUMN_NAME, ORDINAL_POSITION, COLUMN_TYPE, DATA_TYPE,
                    IS_NULLABLE, COLUMN_DEFAULT, COLUMN_KEY, EXTRA, GENERATION_EXPRESSION,
                    CHARACTER_MAXIMUM_LENGTH, NUMERIC_PRECISION, NUMERIC_SCALE, COLUMN_COMMENT
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
             ORDER BY TABLE_NAME, ORDINAL_POSITION'
        )->fetchAll(PDO::FETCH_ASSOC);

        $columns = [];
        foreach ($columnRows as $row) {
            $table = $row['TABLE_NAME'];
            $columns[$table][] = [
                'name' => $row['COLUMN_NAME'],
                'position' => (int) $row['ORDINAL_POSITION'],
                'type' => $row['COLUMN_TYPE'],
                'data_type' => $row['DATA_TYPE'],
                'nullable' => $row['IS_NULLABLE'] === 'YES',
                'default' => $row['COLUMN_DEFAULT'],
                'key' => $row['COLUMN_KEY'],
                'extra' => $row['EXTRA'],
                'formula' => (string) ($row['GENERATION_EXPRESSION'] ?? ''),
                'generated' => str_contains((string) $row['EXTRA'], 'VIRTUAL GENERATED')
                    || str_contains((string) $row['EXTRA'], 'STORED GENERATED'),
                'character_length' => $row['CHARACTER_MAXIMUM_LENGTH'] !== null ? (int) $row['CHARACTER_MAXIMUM_LENGTH'] : null,
                'numeric_precision' => $row['NUMERIC_PRECISION'] !== null ? (int) $row['NUMERIC_PRECISION'] : null,
                'numeric_scale' => $row['NUMERIC_SCALE'] !== null ? (int) $row['NUMERIC_SCALE'] : null,
                'comment' => (string) ($row['COLUMN_COMMENT'] ?? ''),
            ];
        }
        foreach ($tables as $table) {
            $columns[$table] ??= [];
        }

        $indexRows = $pdo->query(
            'SELECT TABLE_NAME, INDEX_NAME, NON_UNIQUE, SEQ_IN_INDEX, COLUMN_NAME, NULLABLE, INDEX_TYPE
             FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE()
             ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX'
        )->fetchAll(PDO::FETCH_ASSOC);

        $indexes = [];
        foreach ($indexRows as $row) {
            $table = $row['TABLE_NAME'];
            $name = $row['INDEX_NAME'];
            if (! isset($indexes[$table][$name])) {
                $indexes[$table][$name] = [
                    'name' => $name,
                    'columns' => [],
                    'unique' => (int) $row['NON_UNIQUE'] === 0,
                    'primary' => $name === 'PRIMARY',
                    'type' => $row['INDEX_TYPE'] ?? 'BTREE',
                ];
            }
            $indexes[$table][$name]['columns'][] = $row['COLUMN_NAME'];
        }

        $uniqueMembership = [];
        foreach ($indexes as $table => $list) {
            foreach ($list as $name => $index) {
                if (! $index['unique'] || $name === 'PRIMARY') {
                    continue;
                }
                foreach ($index['columns'] as $columnName) {
                    $uniqueMembership[$table][$columnName][] = [
                        'name' => $name,
                        'composite' => count($index['columns']) > 1,
                        'columns' => $index['columns'],
                    ];
                }
            }
        }

        $uniqueSingle = [];
        foreach ($uniqueMembership as $table => $byColumn) {
            foreach ($byColumn as $columnName => $memberships) {
                if (count($memberships) === 1 && ! $memberships[0]['composite']) {
                    $uniqueSingle[$table][$columnName] = true;
                }
            }
        }

        $fkRows = $pdo->query(
            'SELECT k.CONSTRAINT_NAME, k.TABLE_NAME, k.COLUMN_NAME, k.REFERENCED_TABLE_NAME,
                    k.REFERENCED_COLUMN_NAME, k.ORDINAL_POSITION, r.UPDATE_RULE, r.DELETE_RULE
             FROM information_schema.KEY_COLUMN_USAGE k
             JOIN information_schema.REFERENTIAL_CONSTRAINTS r
               ON r.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA
              AND r.CONSTRAINT_NAME = k.CONSTRAINT_NAME
              AND r.TABLE_NAME = k.TABLE_NAME
             WHERE k.TABLE_SCHEMA = DATABASE()
               AND k.REFERENCED_TABLE_NAME IS NOT NULL
             ORDER BY k.TABLE_NAME, k.CONSTRAINT_NAME, k.ORDINAL_POSITION'
        )->fetchAll(PDO::FETCH_ASSOC);

        $groupedFks = [];
        foreach ($fkRows as $row) {
            $groupedFks[$row['CONSTRAINT_NAME']][] = $row;
        }

        $foreignKeys = [];
        foreach ($groupedFks as $constraint => $rows) {
            $first = $rows[0];
            $table = $first['TABLE_NAME'];
            $columnNames = array_column($rows, 'COLUMN_NAME');
            $nullable = true;
            foreach ($columnNames as $columnName) {
                $found = null;
                foreach ($columns[$table] ?? [] as $column) {
                    if ($column['name'] === $columnName) {
                        $found = $column;
                        break;
                    }
                }
                if ($found === null || ! $found['nullable']) {
                    $nullable = false;
                    break;
                }
            }

            $foreignKeys[] = [
                'constraint' => $constraint,
                'table' => $table,
                'column' => count($rows) === 1 ? $first['COLUMN_NAME'] : implode(' + ', $columnNames),
                'columns' => $columnNames,
                'ref_table' => $first['REFERENCED_TABLE_NAME'],
                'ref_column' => count($rows) === 1 ? $first['REFERENCED_COLUMN_NAME'] : implode(' + ', array_column($rows, 'REFERENCED_COLUMN_NAME')),
                'ref_columns' => array_column($rows, 'REFERENCED_COLUMN_NAME'),
                'ordinal' => (int) $first['ORDINAL_POSITION'],
                'nullable' => $nullable,
                'on_update' => $first['UPDATE_RULE'],
                'on_delete' => $first['DELETE_RULE'],
                'unique_single' => count($rows) === 1 ? ($uniqueSingle[$table][$first['COLUMN_NAME']] ?? false) : false,
                'composite' => count($rows) > 1,
            ];
        }

        $constraints = [];
        $constraintRows = $pdo->query(
            'SELECT TABLE_NAME, CONSTRAINT_NAME, CONSTRAINT_TYPE
             FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = DATABASE()
             ORDER BY TABLE_NAME, CONSTRAINT_TYPE, CONSTRAINT_NAME'
        )->fetchAll(PDO::FETCH_ASSOC);
        foreach ($constraintRows as $row) {
            $constraints[$row['TABLE_NAME']][] = [
                'name' => $row['CONSTRAINT_NAME'],
                'type' => $row['CONSTRAINT_TYPE'],
            ];
        }

        $checks = [];
        try {
            $checkRows = $pdo->query(
                "SELECT tc.TABLE_NAME, tc.CONSTRAINT_NAME, cc.CHECK_CLAUSE
                 FROM information_schema.TABLE_CONSTRAINTS tc
                 JOIN information_schema.CHECK_CONSTRAINTS cc
                   ON cc.CONSTRAINT_SCHEMA = tc.CONSTRAINT_SCHEMA
                  AND cc.CONSTRAINT_NAME = tc.CONSTRAINT_NAME
                 WHERE tc.CONSTRAINT_SCHEMA = DATABASE()
                   AND tc.CONSTRAINT_TYPE = 'CHECK'
                 ORDER BY tc.TABLE_NAME, tc.CONSTRAINT_NAME"
            )->fetchAll(PDO::FETCH_ASSOC);
            foreach ($checkRows as $row) {
                $checks[$row['TABLE_NAME']][] = [
                    'name' => $row['CONSTRAINT_NAME'],
                    'clause' => (string) $row['CHECK_CLAUSE'],
                ];
            }
        } catch (\Throwable) {
            $checks = [];
        }

        $lastMigration = null;
        if (in_array('migrations', $tables, true)) {
            $last = $pdo->query('SELECT id, migration, batch FROM migrations ORDER BY id DESC LIMIT 1')->fetch(PDO::FETCH_ASSOC);
            if ($last !== false) {
                $path = database_path('migrations/'.$last['migration'].'.php');
                $lastMigration = [
                    'id' => (int) $last['id'],
                    'migration' => $last['migration'],
                    'batch' => (int) $last['batch'],
                    'file_exists' => is_file($path),
                    'file_mtime' => is_file($path) ? date('Y-m-d H:i:s T', filemtime($path)) : null,
                ];
            }
        }

        return [
            'driver' => $driver,
            'database' => $database,
            'server_version' => (string) $pdo->query('SELECT VERSION()')->fetchColumn(),
            'tables' => $columns,
            'table_order' => $tables,
            'indexes' => $indexes,
            'unique_membership' => $uniqueMembership,
            'foreign_keys' => $foreignKeys,
            'constraints' => $constraints,
            'checks' => $checks,
            'last_migration' => $lastMigration,
            'generated_at' => now()->format('Y-m-d H:i:s T'),
        ];
    }
}
