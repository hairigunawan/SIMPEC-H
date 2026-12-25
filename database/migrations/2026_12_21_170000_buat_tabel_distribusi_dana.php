<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distribusi_dana', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_penyewaan_id')
                ->unique()
                ->constrained('transaksi_penyewaan')
                ->restrictOnDelete();
            $table->unsignedBigInteger('jumlah_karung');
            $table->unsignedBigInteger('bagian_pengawas');
            $table->unsignedBigInteger('bagian_operator');
            $table->unsignedBigInteger('bagian_pembantu');
            $table->unsignedBigInteger('bagian_kas_desa');
            $table->foreignId('pengawas_id')->nullable()->constrained('pengguna')->restrictOnDelete();
            $table->foreignId('operator_id')->nullable()->constrained('pengguna')->restrictOnDelete();
            $table->foreignId('pembantu_id')->nullable()->constrained('pengguna')->restrictOnDelete();
            $table->timestamp('pengawas_diterima_pada')->nullable();
            $table->timestamp('operator_diterima_pada')->nullable();
            $table->timestamp('pembantu_diterima_pada')->nullable();
            $table->timestamp('kas_desa_diterima_pada')->nullable();
            $table->foreignId('kas_desa_dikonfirmasi_oleh')->nullable()->constrained('pengguna')->restrictOnDelete();
            $table->timestamps();

            $table->index('pengawas_id');
            $table->index('operator_id');
            $table->index('pembantu_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distribusi_dana');
    }
};
