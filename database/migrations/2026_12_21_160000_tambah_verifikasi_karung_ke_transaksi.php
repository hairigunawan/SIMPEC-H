<?php

use App\Models\Rental;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_penyewaan', function (Blueprint $table) {
            $table->string('status_verifikasi', 32)
                ->default(Rental::STATUS_VERIFIKASI_MENUNGGU)
                ->after('status_pembayaran');
            $table->timestamp('diverifikasi_pada')->nullable()->after('status_verifikasi');
            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->constrained('pengguna')
                ->restrictOnDelete()
                ->after('diverifikasi_pada');
            $table->text('catatan_sengketa')->nullable()->after('diverifikasi_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_penyewaan', function (Blueprint $table) {
            $table->dropColumn([
                'status_verifikasi',
                'diverifikasi_pada',
                'diverifikasi_oleh',
                'catatan_sengketa',
            ]);
        });
    }
};
