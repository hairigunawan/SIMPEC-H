<?php

namespace App\Services\Erd;

class ChenRelationGrouper
{
    public const AUDIT_COLUMNS = [
        'dibuat_oleh',
        'dibayar_oleh',
        'diverifikasi_oleh',
        'dikonfirmasi_oleh',
        'kas_desa_dikonfirmasi_oleh',
    ];

    private const ROLE_COLUMNS = ['pengawas_id', 'operator_id', 'pembantu_id'];

    public function group(array $schema, array $model): array
    {
        $modelFks = [];
        foreach ($model['tables'] as $table => $data) {
            foreach ($data['fks'] as $fk) {
                $modelFks[$table.'.'.$fk['column']] = $fk;
            }
        }

        $groups = [];
        $audit = [];
        $info = [];

        foreach ($schema['foreign_keys'] as $fk) {
            $table = $fk['table'];
            $target = $fk['ref_table'];
            $column = $fk['column'];
            $key = $table.'.'.$column;
            $meta = $modelFks[$key] ?? null;
            if ($meta === null) {
                throw new \RuntimeException("FK tidak ditemukan pada model: {$key}");
            }
            $fk['nama_relasi'] = $meta['nama_relasi'];
            $fk['source_cardinality'] = $meta['source_cardinality'];
            $fk['target_cardinality'] = $meta['target_cardinality'];

            if (in_array($column, self::AUDIT_COLUMNS, true)) {
                $audit[] = $fk;
                $info[$key] = [
                    'audit' => true,
                    'label' => $meta['nama_relasi'],
                    'group_id' => null,
                ];

                continue;
            }

            $label = $this->labelFor($table, $target, $column, (string) $meta['nama_relasi']);
            $pair = [$table, $target];
            sort($pair);
            $groupKey = implode('|', $pair).'|'.$label;

            if (! isset($groups[$groupKey])) {
                $groups[$groupKey] = [
                    'id' => '',
                    'pair' => $pair,
                    'source_table' => $table,
                    'target_table' => $target,
                    'label' => $label,
                    'fks' => [],
                    'columns' => [],
                ];
            }
            $groups[$groupKey]['fks'][] = $fk;
            $groups[$groupKey]['columns'][] = $key;
        }

        $drawn = [];
        foreach ($groups as $group) {
            $first = $group['fks'][0];
            $group['id'] = 'rel_'.$group['source_table'].'_'.$first['column'];
            $allUnique = true;
            foreach ($group['fks'] as $fk) {
                if ($fk['source_cardinality'] !== '1') {
                    $allUnique = false;
                }
            }
            $group['source_cardinality'] = $allUnique ? '1' : 'N';
            $group['target_cardinality'] = '1';
            $drawn[] = $group;
            foreach ($group['fks'] as $fk) {
                $info[$fk['table'].'.'.$fk['column']] = [
                    'audit' => false,
                    'label' => $group['label'],
                    'group_id' => $group['id'],
                ];
            }
        }

        return [
            'drawn' => $drawn,
            'audit' => $audit,
            'info' => $info,
        ];
    }

    private function labelFor(string $table, string $target, string $column, string $fallback): string
    {
        $pair = [$table, $target];
        sort($pair);
        $pairKey = implode('|', $pair);

        return match ($pairKey) {
            'pengajuan_penyewaan|pengguna' => match (true) {
                $column === 'petani_id' => 'Mengajukan',
                in_array($column, self::ROLE_COLUMNS, true) => 'Bertugas Pada',
                default => $fallback,
            },
            'pengguna|transaksi_penyewaan' => match (true) {
                $column === 'petani_id' => 'Memiliki Tagihan',
                in_array($column, self::ROLE_COLUMNS, true) => 'Menangani',
                default => $fallback,
            },
            'distribusi_dana|pengguna' => in_array($column, self::ROLE_COLUMNS, true)
                ? 'Menerima Bagi Hasil'
                : $fallback,
            'pengguna|tutup_hari_kerja' => $column === 'dicatat_oleh' ? 'Mencatat BBM' : $fallback,
            'log_aktivitas|pengguna' => $column === 'pengguna_id' ? 'Mencatat Log' : $fallback,
            'pengguna|tantangan_reset_password' => $column === 'pengguna_id' ? 'Memiliki Tantangan' : $fallback,
            'lahan|pengguna' => $column === 'petani_id' ? 'Memiliki' : $fallback,
            default => $fallback,
        };
    }
}
