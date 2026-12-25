<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('tarif_desa', 'bagian_kas_desa')) {
            Schema::table('tarif_desa', function (Blueprint $table) {
                $table->unsignedBigInteger('bagian_kas_desa')
                    ->storedAs('harga_per_karung - bagian_pengawas - bagian_operator - bagian_pembantu')
                    ->after('bagian_pembantu');
            });
        }

        $driver = Schema::getConnection()->getDriverName();

        if ($driver !== 'sqlite') {
            DB::statement(
                'ALTER TABLE tarif_desa
                 ADD CONSTRAINT tarif_desa_bagian_tidak_melebihi_harga
                 CHECK (bagian_pengawas + bagian_operator + bagian_pembantu <= harga_per_karung)'
            );
        }

        Schema::table('transaksi_penyewaan', function (Blueprint $table) {
            if (! Schema::hasColumn('transaksi_penyewaan', 'bagian_pengawas')) {
                $table->unsignedBigInteger('bagian_pengawas')->nullable()->after('jumlah_karung');
            }
            if (! Schema::hasColumn('transaksi_penyewaan', 'bagian_operator')) {
                $table->unsignedBigInteger('bagian_operator')->nullable()->after('bagian_pengawas');
            }
            if (! Schema::hasColumn('transaksi_penyewaan', 'bagian_pembantu')) {
                $table->unsignedBigInteger('bagian_pembantu')->nullable()->after('bagian_operator');
            }
            if (! Schema::hasColumn('transaksi_penyewaan', 'bagian_kas_desa')) {
                $table->unsignedBigInteger('bagian_kas_desa')->nullable()->after('bagian_pembantu');
            }
        });

        DB::statement(
            'UPDATE transaksi_penyewaan
             SET bagian_pengawas = (SELECT bagian_pengawas FROM tarif_desa WHERE tarif_desa.id = transaksi_penyewaan.tarif_desa_id),
                 bagian_operator = (SELECT bagian_operator FROM tarif_desa WHERE tarif_desa.id = transaksi_penyewaan.tarif_desa_id),
                 bagian_pembantu = (SELECT bagian_pembantu FROM tarif_desa WHERE tarif_desa.id = transaksi_penyewaan.tarif_desa_id),
                 bagian_kas_desa = (SELECT bagian_kas_desa FROM tarif_desa WHERE tarif_desa.id = transaksi_penyewaan.tarif_desa_id)
             WHERE tarif_desa_id IS NOT NULL'
        );
    }

    public function down(): void
    {
        Schema::table('transaksi_penyewaan', function (Blueprint $table) {
            $table->dropColumn(['bagian_pengawas', 'bagian_operator', 'bagian_pembantu', 'bagian_kas_desa']);
        });

        Schema::table('tarif_desa', function (Blueprint $table) {
            $table->dropColumn('bagian_kas_desa');
        });
    }
};
