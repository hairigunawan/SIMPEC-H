<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_penyewaan_id')
                ->constrained('transaksi_penyewaan')
                ->restrictOnDelete();
            $table->string('metode', 16);
            $table->string('status', 32)->default('pending');
            $table->unsignedBigInteger('jumlah');
            $table->unsignedBigInteger('biaya_midtrans')->nullable();
            $table->string('midtrans_order_id', 64)->unique()->nullable();
            $table->string('midtrans_transaction_id', 64)->nullable();
            $table->string('midtrans_payment_type', 32)->nullable();
            $table->string('midtrans_status', 32)->nullable();
            $table->string('snap_token', 255)->nullable();
            $table->string('snap_redirect_url', 2048)->nullable();
            $table->timestamp('kedaluwarsa_pada')->nullable();
            $table->timestamp('dibayar_pada')->nullable();
            $table->foreignId('dikonfirmasi_oleh')->nullable()->constrained('pengguna')->restrictOnDelete();
            $table->json('payload_webhook')->nullable();
            $table->timestamps();

            $table->index('transaksi_penyewaan_id');
            $table->index('status');
            $table->index('midtrans_status');

            $table->unsignedBigInteger('aktif_key')
                ->nullable()
                ->virtualAs("CASE WHEN status IN ('pending','paid') THEN transaksi_penyewaan_id END");
            $table->unique('aktif_key', 'pembayaran_aktif_unique');
        });

        DB::statement(
            "INSERT INTO pembayaran (
                transaksi_penyewaan_id, metode, status, jumlah,
                midtrans_order_id, midtrans_transaction_id, midtrans_payment_type, midtrans_status,
                snap_token, snap_redirect_url, kedaluwarsa_pada, dibayar_pada, created_at, updated_at
            )
            SELECT
                id,
                CASE WHEN midtrans_payment_type = 'qris' THEN 'qris' ELSE 'va' END,
                CASE midtrans_status
                    WHEN 'settlement' THEN 'paid'
                    WHEN 'pending' THEN 'pending'
                    WHEN 'deny' THEN 'failed'
                    WHEN 'failure' THEN 'failed'
                    WHEN 'expire' THEN 'expired'
                    WHEN 'cancel' THEN 'cancelled'
                    ELSE 'pending'
                END,
                total_biaya,
                midtrans_order_id,
                midtrans_transaction_id,
                midtrans_payment_type,
                midtrans_status,
                snap_token,
                snap_redirect_url,
                kedaluwarsa_pembayaran_pada,
                dibayar_pada,
                created_at,
                updated_at
            FROM transaksi_penyewaan
            WHERE midtrans_order_id IS NOT NULL"
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
