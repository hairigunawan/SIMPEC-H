<?php

namespace App\Services\Erd;

class DocumentationRenderer
{
    public function renderKamus(array $schema, array $model, array $keterangan): string
    {
        $lines = [];
        $lines[] = '# Kamus Data SIMPEC-H';
        $lines[] = '';
        $lines[] = '- Dibuat: '.$schema['generated_at'];
        $lines[] = '- Sumber: `information_schema` database `'.$schema['database'].'` (MySQL '.$schema['server_version'].'), hanya membaca skema.';
        if ($schema['last_migration'] !== null) {
            $lines[] = '- Migration terakhir: `'.$schema['last_migration']['migration'].'` (id '.$schema['last_migration']['id'].', batch '.$schema['last_migration']['batch'].')';
        } else {
            $lines[] = '- Migration terakhir: tidak ditemukan';
        }
        $totalColumns = array_sum(array_map('count', $schema['tables']));
        $lines[] = '- Jumlah tabel: '.count($schema['tables']).' (domain '.count($model['domain_tables']).', teknis '.count($model['technical_tables']).')';
        $lines[] = '- Jumlah kolom: '.$totalColumns.' (domain '.$model['domain_column_count'].', teknis '.$model['technical_column_count'].')';
        $lines[] = '- Jumlah FK: '.count($schema['foreign_keys']).'; relasi logis: '.count($model['logical_relations']);
        $lines[] = '';
        $lines[] = 'Ringkasan menurut kelompok:';
        $lines[] = '';
        $lines[] = '| Kelompok | Jumlah tabel | Jumlah kolom |';
        $lines[] = '|---|---:|---:|';
        $summary = [];
        $groupOrder = [];
        foreach (array_keys($keterangan['kelompok'] ?? []) as $groupKey) {
            $groupOrder[] = $this->groupLabel($keterangan, $groupKey);
        }
        foreach ($schema['tables'] as $table => $definition) {
            $meta = $model['tables'][$table]['meta'];
            $group = $this->groupLabel($keterangan, $meta['kelompok'] ?? 'teknis');
            $summary[$group]['tables'] = ($summary[$group]['tables'] ?? 0) + 1;
            $summary[$group]['columns'] = ($summary[$group]['columns'] ?? 0) + count($definition);
        }
        uksort($summary, function (string $a, string $b) use ($groupOrder): int {
            $posA = array_search($a, $groupOrder, true);
            $posB = array_search($b, $groupOrder, true);
            $posA = $posA === false ? PHP_INT_MAX : $posA;
            $posB = $posB === false ? PHP_INT_MAX : $posB;

            return $posA <=> $posB;
        });
        foreach ($summary as $group => $row) {
            $lines[] = '| '.$this->md($group).' | '.$row['tables'].' | '.$row['columns'].' |';
        }
        $lines[] = '';
        $lines[] = 'Kolom teknis generated (`lahan_aktif_key`, `aktif_key`) dan seluruh kolom lain tetap dicatat di sini. Kolom turunan bisnis `tarif_desa.bagian_kas_desa` digambarkan sebagai elips putus-putus; kolom turunan teknis tidak digambar.';
        $lines[] = '';

        foreach ($this->orderedTables($schema, $model, $keterangan) as $table) {
            $data = $model['tables'][$table];
            $meta = $data['meta'];
            $columns = $data['columns'];

            $pk = array_keys(array_filter($columns, fn (array $column): bool => $column['is_pk']));
            $uniqueIndexes = [];
            foreach ($schema['indexes'][$table] ?? [] as $index) {
                if ($index['unique'] && ! $index['primary']) {
                    $uniqueIndexes[] = $index['name'].' ('.implode(', ', $index['columns']).')';
                }
            }
            $fkList = [];
            foreach ($data['fks'] as $fk) {
                $fkList[] = $fk['table'].'.'.$fk['column'].' -> '.$fk['ref_table'].'.'.$fk['ref_column'].' ('.$fk['constraint'].'; ON DELETE '.$fk['on_delete'].')';
            }
            $checkList = [];
            foreach ($schema['checks'][$table] ?? [] as $check) {
                $checkList[] = $check['name'].' ('.$check['clause'].')';
            }
            $indexList = [];
            foreach ($schema['indexes'][$table] ?? [] as $index) {
                $indexList[] = ($index['unique'] ? 'unique ' : 'index ').$index['name'].' ('.implode(', ', $index['columns']).')';
            }
            $derived = [];
            $deprecated = [];
            $hidden = [];
            foreach ($columns as $name => $column) {
                if ($column['generated'] || $column['derived_business']) {
                    $derived[] = '`'.$name.'` ('.$column['extra'].'): '.($column['rumus'] !== '' ? $column['rumus'] : '-');
                }
                if ($column['hidden_technical']) {
                    $hidden[] = '`'.$name.'`';
                }
                if (str_contains($column['status'], 'deprecated/duplikat')) {
                    $deprecated[] = '`'.$name.'` — '.$column['catatan'];
                }
            }

            $lines[] = '### tabel `'.$table.'` — '.count($columns).' kolom';
            $lines[] = '';
            $lines[] = '- Nama tabel: `'.$table.'`';
            $lines[] = '- Kelompok: '.$this->md($this->groupLabel($keterangan, $meta['kelompok'] ?? 'teknis'));
            $lines[] = '- Fungsi: '.$this->md((string) ($meta['fungsi'] ?? 'perlu konfirmasi'));
            $lines[] = '- Kunci utama: '.($pk === [] ? '-' : implode(', ', array_map(fn (string $name): string => '`'.$name.'`', $pk)));
            $lines[] = '- Unique index: '.($uniqueIndexes === [] ? '-' : implode('; ', $uniqueIndexes));
            $lines[] = '- Foreign key: '.($fkList === [] ? '-' : implode('; ', $fkList));
            $lines[] = '- Check constraint: '.($checkList === [] ? '-' : implode('; ', $checkList));
            $lines[] = '- Indeks: '.($indexList === [] ? '-' : implode('; ', $indexList));
            $lines[] = '- Kolom turunan/generated (rumus): '.($derived === [] ? '-' : implode('; ', $derived));
            $lines[] = '- Kolom teknis disembunyikan dari diagram: '.($hidden === [] ? '-' : implode(', ', $hidden));
            $lines[] = '- Kolom deprecated/duplikat: '.($deprecated === [] ? '-' : implode('; ', $deprecated));
            $lines[] = '';
            $lines[] = '| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |';
            $lines[] = '|---:|---|---|---|---|---|---|---|---|---|---|---|---|';
            $number = 1;
            foreach ($columns as $name => $column) {
                $unique = [];
                foreach ($column['unique_indexes'] as $membership) {
                    $unique[] = $membership['name'].($membership['composite'] ? ' (gabungan: '.implode(', ', $membership['columns']).')' : '');
                }
                $fk = $column['fk_targets'] === [] ? '-' : implode(', ', array_map(fn (string $target): string => '`'.$target.'`', $column['fk_targets']));
                $formula = $column['rumus'];
                if ($column['catatan'] !== '') {
                    $formula = $formula === '' ? $column['catatan'] : $formula.' — '.$column['catatan'];
                }
                $lines[] = '| '.$number
                    .' | `'.$table.'`'
                    .' | `'.$name.'`'
                    .' | '.$this->md($column['type'])
                    .' | '.$this->md($this->lengthPrecision($column))
                    .' | '.($column['nullable'] ? 'ya' : 'tidak')
                    .' | '.$this->defaultValue($column['default'])
                    .' | '.($column['is_pk'] ? 'ya' : '-')
                    .' | '.$fk
                    .' | '.($unique === [] ? '-' : $this->md(implode('; ', $unique)))
                    .' | '.$this->md($column['status'])
                    .' | '.$this->md($formula === '' ? '-' : $formula)
                    .' | '.$this->md($column['keterangan'] !== '' ? $column['keterangan'] : 'perlu konfirmasi')
                    .' |';
                $number++;
            }
            $lines[] = '';
        }

        return implode("\n", $lines)."\n";
    }

    public function renderDaftar(array $schema, array $model, array $keterangan): string
    {
        $totalColumns = array_sum(array_map('count', $schema['tables']));
        $lines = [];
        $lines[] = '# Daftar Entitas dan Relasi — SIMPEC-H';
        $lines[] = '';
        $lines[] = '- Dibuat: '.$schema['generated_at'];
        $lines[] = '- Sumber: `information_schema` database `'.$schema['database'].'` (MySQL '.$schema['server_version'].'), hanya membaca skema.';
        if ($schema['last_migration'] !== null) {
            $lines[] = '- Migration terakhir: `'.$schema['last_migration']['migration'].'` (id '.$schema['last_migration']['id'].', batch '.$schema['last_migration']['batch'].')';
            if ($schema['last_migration']['file_mtime'] !== null) {
                $lines[] = '- Waktu file migration terakhir: '.$schema['last_migration']['file_mtime'];
            }
        } else {
            $lines[] = '- Migration terakhir: tidak ditemukan';
        }
        $lines[] = '- Jumlah tabel: '.count($schema['tables']).' (domain '.count($model['domain_tables']).', teknis '.count($model['technical_tables']).')';
        $lines[] = '- Jumlah kolom: '.$totalColumns.' (domain '.$model['domain_column_count'].', teknis '.$model['technical_column_count'].')';
        $lines[] = '- Jumlah FK: '.count($schema['foreign_keys']).'; relasi logis: '.count($model['logical_relations']).' (tidak dihitung sebagai FK).';
        $lines[] = '';
        $lines[] = 'ERD lama tidak dijadikan sumber skema. Nama entitas ERD lama hanya dipakai di bagian 4 untuk memetakan perbedaan. Diagram utama berada dalam satu halaman Draw.io (`erd.drawio`) dengan notasi Chen; setiap entitas tampil satu kali dan FK digambar sebagai belah ketupat relasi yang dikelompokkan per pasangan tabel/makna, kecuali FK audit yang ditandai `relasi audit`.';
        $lines[] = '';
        $lines[] = '## 1. Daftar Entitas';
        $lines[] = '';
        $lines[] = '| No | Entitas (tabel) | Kelompok | Fungsi singkat |';
        $lines[] = '|---:|---|---|---|';
        $no = 1;
        foreach ($this->orderedDomainTables($model, $keterangan) as $table) {
            $data = $model['tables'][$table];
            $lines[] = '| '.$no.' | `'.$table.'` | '.$this->md($this->groupLabel($keterangan, $data['meta']['kelompok'] ?? 'teknis')).' | '.$this->md((string) ($data['meta']['fungsi'] ?? 'perlu konfirmasi')).' |';
            $no++;
        }
        $lines[] = '';
        $lines[] = 'Tabel teknis Laravel ('.count($model['technical_tables']).' tabel) tidak masuk diagram domain dan didaftarkan di bagian 5.';
        $lines[] = '';

        $lines[] = '## 2. Daftar dan Penjelasan Relasi';
        $lines[] = '';
        $lines[] = '### 2.1 Relasi berbasis foreign key (fisik)';
        $lines[] = '';
        $lines[] = 'Seluruh FK database tercantum di bawah ini. FK yang digambar dirangkum menjadi satu belah ketupat relasi per kelompok pasangan tabel dan makna; FK audit tidak digambar di halaman utama dan ditandai **relasi audit**.';
        $lines[] = '';
        $lines[] = '| No | Relasi | Entitas | Kardinalitas | Penjelasan |';
        $lines[] = '|---:|---|---|---|---|';
        $no = 1;
        $namaMap = [];
        foreach ($model['tables'] as $table => $data) {
            foreach ($data['fks'] as $fk) {
                $namaMap[$table.'.'.$fk['column']] = $fk;
            }
        }
        $grouping = (new ChenRelationGrouper)->group($schema, $model);
        $groupSizes = [];
        foreach ($grouping['drawn'] as $group) {
            $groupSizes[$group['id']] = count($group['fks']);
        }
        foreach ($schema['foreign_keys'] as $fk) {
            $key = $fk['table'].'.'.$fk['column'];
            $fkData = $namaMap[$key] ?? null;
            $info = $grouping['info'][$key] ?? null;
            $isAudit = (bool) ($info['audit'] ?? false);
            $nama = $info['label'] ?? ($fkData['nama_relasi'] ?? 'Berhubungan');
            $sourceCard = $fkData['source_cardinality'] ?? ($fk['unique_single'] ? '1' : 'N');
            $targetCard = $fkData['target_cardinality'] ?? '1';
            $wajib = $fk['nullable'] ? 'opsional (kolom nullable)' : 'wajib (kolom NOT NULL)';
            $cardinality = $sourceCard.' : '.$targetCard.($fk['nullable'] ? ' (sisi sumber opsional)' : '');
            $status = '';
            if ($isAudit) {
                $status = 'Status: relasi audit — tidak digambar di halaman utama; ';
            } elseif ($info !== null && ($groupSizes[$info['group_id']] ?? 1) > 1) {
                $status = 'Digambar bersama '.$groupSizes[$info['group_id']].' FK dalam satu belah ketupat relasi `'.$nama.'`; ';
            }
            $explanation = "Kolom FK `{$fk['table']}.{$fk['column']}` pada `{$fk['table']}` ({$wajib}) merujuk `{$fk['ref_table']}.{$fk['ref_column']}`. "
                .$status
                ."Kardinalitas {$sourceCard} (sumber) : {$targetCard} (tujuan). "
                ."Nama relasi pada diagram: **{$nama}**. "
                ."Constraint `{$fk['constraint']}`; ON DELETE {$fk['on_delete']}; ON UPDATE {$fk['on_update']}; FK komposit: ".($fk['composite'] ? 'ya' : 'tidak').'; unique single: '.($fk['unique_single'] ? 'ya' : 'tidak').'.';
            $lines[] = '| '.$no.' | '.$this->md($nama).' | `'.$fk['table'].'.'.$fk['column'].'` -> `'.$fk['ref_table'].'.'.$fk['ref_column'].'` | '.$this->md($cardinality).' | '.$this->md($explanation).' |';
            $no++;
        }
        $lines[] = '';

        $lines[] = '### 2.2 Relasi logis (tanpa FK fisik)';
        $lines[] = '';
        $lines[] = '| No | Relasi | Entitas | Kardinalitas | Penjelasan |';
        $lines[] = '|---:|---|---|---|---|';
        $no = 1;
        foreach ($model['logical_relations'] as $relation) {
            $desc = trim(($relation['keterangan'] ?? '').' Kolom `'.$relation['dari'].'.tipe_subjek` + `'.$relation['dari'].'.id_subjek` bersifat polimorfik; diagram menampilkan satu belah ketupat relasi logis dan satu kotak catatan dengan garis putus-putus berlabel `logis`; relasi ini bukan FK database.');
            $lines[] = '| '.$no.' | '.$this->md((string) ($relation['label'] ?? 'logis: subjek polimorfik')).' | `'.$relation['dari'].'.tipe_subjek + '.$relation['dari'].'.id_subjek` -> `'.$relation['ke'].'` | logis (polimorfik) | '.$this->md($desc).' |';
            $no++;
        }
        $lines[] = '';

        $lines[] = '## 3. Catatan Desain';
        $lines[] = '';
        $lines[] = '### 3.1 Fakta dari skema';
        $lines[] = '';
        $lines[] = '- Jumlah tabel: '.count($schema['tables']).' (domain '.count($model['domain_tables']).', teknis '.count($model['technical_tables']).')';
        $lines[] = '- Jumlah kolom: '.$totalColumns.' (domain '.$model['domain_column_count'].', teknis '.$model['technical_column_count'].')';
        $lines[] = '- Jumlah FK: '.count($schema['foreign_keys']).'; relasi logis: '.count($model['logical_relations']);
        $lines[] = '- Belah ketupat relasi di diagram: '.count($grouping['drawn']).' kelompok (mewakili '.array_sum($groupSizes).' FK); FK audit tidak digambar: '.count($grouping['audit']).' ('.implode(', ', array_map(fn (array $fk): string => '`'.$fk['table'].'.'.$fk['column'].'`', $grouping['audit'])).').';
        $lines[] = '- Jumlah constraint CHECK: '.array_sum(array_map('count', $schema['checks']));
        $lines[] = '';
        $lines[] = '#### Kolom turunan/generated';
        $lines[] = '';
        $lines[] = '| Tabel | Kolom | Extra | Rumus | Digambar di diagram? |';
        $lines[] = '|---|---|---|---|---|';
        foreach ($schema['tables'] as $table => $definition) {
            foreach ($definition as $column) {
                if (! $column['generated']) {
                    continue;
                }
                $modelColumn = $model['tables'][$table]['columns'][$column['name']];
                $rumus = $modelColumn['rumus'] !== '' ? $modelColumn['rumus'] : $column['formula'];
                $label = $modelColumn['hidden_technical']
                    ? 'tidak (teknis)'
                    : ($modelColumn['derived_business'] ? 'ya (elips putus-putus)' : 'ya');
                $lines[] = '| `'.$table.'` | `'.$column['name'].'` | '.$this->md($column['extra']).' | '.$this->md($rumus).' | '.$label.' |';
            }
        }
        $lines[] = '';
        $lines[] = '#### Unique index (termasuk gabungan)';
        $lines[] = '';
        $lines[] = '| Tabel | Nama indeks | Kolom | Jenis |';
        $lines[] = '|---|---|---|---|';
        foreach ($schema['indexes'] as $table => $list) {
            foreach ($list as $name => $index) {
                if ($index['primary'] || ! $index['unique']) {
                    continue;
                }
                $lines[] = '| `'.$table.'` | `'.$index['name'].'` | '.implode(', ', array_map(fn (string $column): string => '`'.$column.'`', $index['columns'])).' | '.(count($index['columns']) > 1 ? 'gabungan' : 'tunggal').' |';
            }
        }
        $lines[] = '';
        $lines[] = '#### Constraint CHECK';
        $lines[] = '';
        $lines[] = '| Tabel | Nama | Klausa |';
        $lines[] = '|---|---|---|';
        foreach ($schema['checks'] as $table => $list) {
            foreach ($list as $check) {
                $lines[] = '| `'.$table.'` | `'.$check['name'].'` | '.$this->md($check['clause']).' |';
            }
        }
        $lines[] = '';
        $lines[] = '#### Aturan ON DELETE/UPDATE pada FK';
        $lines[] = '';
        $lines[] = '| Aturan | Jumlah | Keterangan |';
        $lines[] = '|---|---:|---|';
        $rules = [];
        foreach ($schema['foreign_keys'] as $fk) {
            $rule = $fk['on_delete'].' / '.$fk['on_update'];
            $rules[$rule]['count'] = ($rules[$rule]['count'] ?? 0) + 1;
            if ($fk['on_delete'] !== 'RESTRICT' || $fk['on_update'] !== 'NO ACTION') {
                $rules[$rule]['tables'][] = $fk['table'].'.'.$fk['column'];
            }
        }
        foreach ($rules as $rule => $row) {
            $detail = $row['count'].' FK';
            if (isset($row['tables'])) {
                $detail .= ': '.implode(', ', array_unique($row['tables']));
            }
            $lines[] = '| '.$rule.' | '.$row['count'].' | '.$this->md($detail).' |';
        }
        $lines[] = '';
        $lines[] = '#### Kolom deprecated/duplikat';
        $lines[] = '';
        $lines[] = '| Tabel | Kolom | Catatan |';
        $lines[] = '|---|---|---|';
        $foundDeprecated = false;
        foreach ($schema['tables'] as $table => $definition) {
            foreach ($definition as $column) {
                $status = $model['tables'][$table]['columns'][$column['name']]['status'] ?? '';
                if (! str_contains($status, 'deprecated/duplikat')) {
                    continue;
                }
                $foundDeprecated = true;
                $lines[] = '| `'.$table.'` | `'.$column['name'].'` | '.$this->md($model['tables'][$table]['columns'][$column['name']]['catatan']).' |';
            }
        }
        if (! $foundDeprecated) {
            $lines[] = '| - | - | Tidak ada |';
        }
        $lines[] = '';
        $lines[] = '#### Kolom teknis yang disembunyikan dari diagram';
        $lines[] = '';
        $lines[] = '- '.($model['hidden_technical_columns'] === [] ? 'Tidak ada' : implode(', ', array_map(fn (string $column): string => '`'.$column.'`', $model['hidden_technical_columns'])));
        $lines[] = '';
        $lines[] = '### 3.2 Catatan tangan';
        $lines[] = '';
        foreach ($keterangan['catatan_desain'] ?? [] as $note) {
            $lines[] = '- '.$this->md((string) $note);
        }
        $lines[] = '';

        $lines[] = '## 4. Perbedaan dengan ERD Lama';
        $lines[] = '';
        $lines[] = 'ERD lama tidak dijadikan sumber skema. Tabel berikut memetakan nama lama ke nama sekarang; status didukung migration dan skema berjalan.';
        $lines[] = '';
        $lines[] = '| Nama lama | Nama sekarang | Status |';
        $lines[] = '|---|---|---|';
        foreach ($keterangan['perbedaan_erd_lama'] ?? [] as $row) {
            $lines[] = '| '.($row['lama'] ?? '-').' | '.($row['sekarang'] ?? '-').' | '.($row['status'] ?? '-').' |';
        }
        $lines[] = '';
        $lines[] = '### Entitas ERD lama dan keberadaan di database';
        $lines[] = '';
        $lines[] = '| ERD lama | Peta ke | Ada di database? |';
        $lines[] = '|---|---|---|';
        $missingOld = [];
        foreach ($keterangan['erd_lama_entitas'] ?? [] as $row) {
            $exists = (bool) ($row['ada_di_database'] ?? false);
            $lines[] = '| '.($row['lama'] ?? '-').' | '.($row['sekarang'] ?? '-').' | '.($exists ? 'ya' : 'tidak').' |';
            if (! $exists) {
                $missingOld[] = $row['lama'] ?? '-';
            }
        }
        $lines[] = '';
        $lines[] = 'Tabel ERD lama yang tidak ditemukan di database: '.($missingOld === [] ? 'tidak ada (semua sudah di-rename atau diganti)' : implode(', ', $missingOld)).'.';
        $lines[] = '';
        $lines[] = 'Tabel baru yang tidak ada di ERD lama: `lahan`, `pembayaran`, `distribusi_dana`, `tutup_hari_kerja` (menggantikan `pengeluaran_alat` / `biaya_mobilisasi_harian`); `penugasan_operator` menyatu menjadi kolom `operator_id`/`pembantu_id` di `pengajuan_penyewaan` dan `transaksi_penyewaan`.';
        $lines[] = '';
        $lines[] = 'Catatan: `biaya_perbaikan_alat` dan tabel `notifikasi` yang disebut panduan tidak ditemukan di database aktif; keduanya tidak digambar.';
        $lines[] = '';

        $lines[] = '## 5. Lampiran Tabel Teknis Laravel';
        $lines[] = '';
        $lines[] = 'Tabel teknis berikut tidak masuk diagram domain. Kolom lengkap ada di `kamus-data.md`.';
        $lines[] = '';
        $lines[] = '| No | Tabel | Fungsi | Jumlah kolom |';
        $lines[] = '|---:|---|---|---:|';
        $functions = [];
        foreach ($keterangan['lampiran_teknis'] ?? [] as $row) {
            $functions[$row['tabel']] = $row['fungsi'];
        }
        $no = 1;
        foreach ($model['technical_tables'] as $table) {
            $lines[] = '| '.$no.' | `'.$table.'` | '.$this->md((string) ($functions[$table] ?? 'perlu konfirmasi')).' | '.count($model['tables'][$table]['columns']).' |';
            $no++;
        }
        $lines[] = '';

        return implode("\n", $lines)."\n";
    }

    private function orderedTables(array $schema, array $model, array $keterangan): array
    {
        $ordered = [];
        foreach ($this->orderedDomainTables($model, $keterangan) as $table) {
            $ordered[$table] = true;
        }
        foreach ($model['technical_tables'] as $table) {
            $ordered[$table] = true;
        }
        foreach ($schema['table_order'] as $table) {
            $ordered[$table] = true;
        }

        return array_keys($ordered);
    }

    private function orderedDomainTables(array $model, array $keterangan): array
    {
        $preferred = [
            'pengguna', 'lahan', 'alat_combine_harvester', 'pengajuan_penyewaan',
            'transaksi_penyewaan', 'pembayaran', 'distribusi_dana', 'tarif_desa',
            'tutup_hari_kerja', 'log_aktivitas', 'tantangan_reset_password',
        ];
        $ordered = [];
        foreach ($preferred as $table) {
            if (in_array($table, $model['domain_tables'], true)) {
                $ordered[] = $table;
            }
        }
        foreach ($model['domain_tables'] as $table) {
            if (! in_array($table, $ordered, true)) {
                $ordered[] = $table;
            }
        }

        return $ordered;
    }

    private function groupLabel(array $keterangan, string $key): string
    {
        return $keterangan['kelompok'][$key] ?? $key;
    }

    private function lengthPrecision(array $column): string
    {
        if (preg_match('/\((\d+)(?:,(\d+))?\)/', $column['type'], $matches)) {
            return isset($matches[2]) ? $matches[1].','.$matches[2] : $matches[1];
        }
        if ($column['character_length'] !== null) {
            return (string) $column['character_length'];
        }
        if ($column['numeric_precision'] !== null && $column['numeric_scale'] !== null) {
            return $column['numeric_scale'] > 0
                ? $column['numeric_precision'].','.$column['numeric_scale']
                : (string) $column['numeric_precision'];
        }

        return '-';
    }

    private function md(string $value): string
    {
        return str_replace(['|', "\r\n", "\n"], ['\|', ' ', ' '], (string) $value);
    }

    private function defaultValue(mixed $default): string
    {
        if ($default === null) {
            return '-';
        }
        if (is_bool($default)) {
            return $default ? '1' : '0';
        }

        return '`'.str_replace('`', '', (string) $default).'`';
    }
}
