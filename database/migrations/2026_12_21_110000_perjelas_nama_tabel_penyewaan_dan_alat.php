<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('alat') && ! Schema::hasTable('alat_combine_harvester')) {
            Schema::rename('alat', 'alat_combine_harvester');
        } elseif (Schema::hasTable('alat_combine') && ! Schema::hasTable('alat_combine_harvester')) {
            Schema::rename('alat_combine', 'alat_combine_harvester');
        }

        if (Schema::hasTable('permintaan_panen') && ! Schema::hasTable('pengajuan_penyewaan')) {
            Schema::rename('permintaan_panen', 'pengajuan_penyewaan');
        }

        if (Schema::hasTable('penyewaan') && ! Schema::hasTable('transaksi_penyewaan')) {
            Schema::rename('penyewaan', 'transaksi_penyewaan');
        }

        if (
            Schema::hasTable('transaksi_penyewaan')
            && Schema::hasColumn('transaksi_penyewaan', 'permintaan_panen_id')
            && ! Schema::hasColumn('transaksi_penyewaan', 'pengajuan_penyewaan_id')
        ) {
            Schema::table('transaksi_penyewaan', function (Blueprint $table) {
                $table->renameColumn('permintaan_panen_id', 'pengajuan_penyewaan_id');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasTable('transaksi_penyewaan')
            && Schema::hasColumn('transaksi_penyewaan', 'pengajuan_penyewaan_id')
            && ! Schema::hasColumn('transaksi_penyewaan', 'permintaan_panen_id')
        ) {
            Schema::table('transaksi_penyewaan', function (Blueprint $table) {
                $table->renameColumn('pengajuan_penyewaan_id', 'permintaan_panen_id');
            });
        }

        if (Schema::hasTable('transaksi_penyewaan') && ! Schema::hasTable('penyewaan')) {
            Schema::rename('transaksi_penyewaan', 'penyewaan');
        }

        if (Schema::hasTable('pengajuan_penyewaan') && ! Schema::hasTable('permintaan_panen')) {
            Schema::rename('pengajuan_penyewaan', 'permintaan_panen');
        }

        if (Schema::hasTable('alat_combine_harvester') && ! Schema::hasTable('alat')) {
            Schema::rename('alat_combine_harvester', 'alat');
        }
    }
};
