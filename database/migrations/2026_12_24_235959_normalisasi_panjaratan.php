<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            foreach (['pengguna', 'lahan', 'pengajuan_penyewaan', 'transaksi_penyewaan', 'tarif_desa'] as $table) {
                DB::table($table)->whereRaw('LOWER(TRIM(desa)) = ?', ['penjaratan'])->update(['desa' => 'Panjaratan']);
            }
        });
    }

    public function down(): void
    {
        // Ejaan yang sudah benar sebelum migrasi tidak dapat dibedakan dari hasil koreksi.
    }
};
