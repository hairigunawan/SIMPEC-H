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
        Schema::table('rentals', function (Blueprint $table) {
            $table->string('midtrans_order_id', 64)->nullable();
            $table->string('midtrans_transaction_id', 64)->nullable();
            $table->string('midtrans_payment_type', 32)->nullable();
            $table->string('midtrans_status', 32)->nullable();
            $table->string('snap_token', 255)->nullable();
            $table->string('snap_redirect_url', 2048)->nullable();
            $table->timestamp('payment_expires_at')->nullable();

            $table->unique('midtrans_order_id');
            $table->index('midtrans_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropUnique(['midtrans_order_id']);
            $table->dropIndex(['midtrans_status']);
            $table->dropColumn([
                'midtrans_order_id',
                'midtrans_transaction_id',
                'midtrans_payment_type',
                'midtrans_status',
                'snap_token',
                'snap_redirect_url',
                'payment_expires_at',
            ]);
        });
    }
};
