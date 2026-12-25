<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_penyewaan', function (Blueprint $table) {
            $table->foreignId('lahan_id')
                ->nullable()
                ->after('petani_id')
                ->constrained('lahan')
                ->restrictOnDelete();
            $table->decimal('jarak_km', 8, 2)->nullable()->after('desa');
            $table->unsignedInteger('durasi_menit')->nullable()->after('jarak_km');
        });

        Schema::table('pengajuan_penyewaan', function (Blueprint $table) {
            $table->unsignedBigInteger('lahan_aktif_key')
                ->nullable()
                ->virtualAs("CASE WHEN status IN ('pending', 'approved', 'scheduled') THEN lahan_id END");
        });

        Schema::table('pengajuan_penyewaan', function (Blueprint $table) {
            $table->unique('lahan_aktif_key', 'pengajuan_penyewaan_lahan_aktif_unique');
        });

        Schema::table('transaksi_penyewaan', function (Blueprint $table) {
            $table->foreignId('lahan_id')
                ->nullable()
                ->after('pengajuan_penyewaan_id')
                ->constrained('lahan')
                ->restrictOnDelete();
        });

        DB::statement(
            'UPDATE transaksi_penyewaan
             SET lahan_id = (
                 SELECT pengajuan_penyewaan.lahan_id
                 FROM pengajuan_penyewaan
                 WHERE pengajuan_penyewaan.id = transaksi_penyewaan.pengajuan_penyewaan_id
             )
             WHERE lahan_id IS NULL AND pengajuan_penyewaan_id IS NOT NULL'
        );
    }

    public function down(): void
    {
        Schema::table('transaksi_penyewaan', function (Blueprint $table) {
            $table->dropForeign(['lahan_id']);
            $table->dropColumn('lahan_id');
        });

        Schema::table('pengajuan_penyewaan', function (Blueprint $table) {
            $table->dropUnique('pengajuan_penyewaan_lahan_aktif_unique');
        });

        Schema::table('pengajuan_penyewaan', function (Blueprint $table) {
            $table->dropColumn(['lahan_aktif_key', 'durasi_menit', 'jarak_km', 'lahan_id']);
        });
    }
};
