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
        Schema::table('users', function (Blueprint $table) {
            $table->string('alamat')->nullable()->after('desa');
        });

        Schema::table('machines', function (Blueprint $table) {
            $table->decimal('pool_latitude', 11, 8)->nullable()->after('notes');
            $table->decimal('pool_longitude', 11, 8)->nullable()->after('pool_latitude');
        });

        Schema::table('machine_expenses', function (Blueprint $table) {
            $table->decimal('bbm_liter', 8, 2)->nullable()->after('amount');
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->string('status')->default('active')->after('payment_status');
            $table->timestamp('completed_at')->nullable()->after('paid_at');
            $table->string('bukti_foto')->nullable()->after('completed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['status', 'completed_at', 'bukti_foto']);
        });

        Schema::table('machine_expenses', function (Blueprint $table) {
            $table->dropColumn('bbm_liter');
        });

        Schema::table('machines', function (Blueprint $table) {
            $table->dropColumn(['pool_latitude', 'pool_longitude']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('alamat');
        });
    }
};
