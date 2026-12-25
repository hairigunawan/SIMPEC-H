<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('pengeluaran_alat');

        Schema::create('tutup_hari_kerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alat_id')->constrained('alat')->restrictOnDelete();
            $table->date('tanggal');
            $table->foreignId('dicatat_oleh')->constrained('pengguna')->restrictOnDelete();
            $table->decimal('liter_bbm', 6, 2);
            $table->unsignedBigInteger('harga_per_liter');
            $table->unsignedBigInteger('total_biaya');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->unsignedInteger('jumlah_karung');
            $table->timestamps();

            $table->unique(['alat_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutup_hari_kerja');

        Schema::create('pengeluaran_alat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alat_id')->nullable()->constrained('alat')->nullOnDelete();
            $table->foreignId('penyewaan_id')->nullable()->constrained('penyewaan')->nullOnDelete();
            $table->string('jenis');
            $table->date('tanggal_pengeluaran');
            $table->unsignedBigInteger('jumlah');
            $table->decimal('bbm_liter', 8, 2)->nullable();
            $table->string('deskripsi')->nullable();
            $table->foreignId('dibuat_oleh')->constrained('pengguna')->restrictOnDelete();
            $table->string('path_bukti')->nullable();
            $table->timestamps();

            $table->index(['jenis', 'tanggal_pengeluaran']);
        });
    }
};
