<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->char('nik', 16)->nullable()->change();
            $table->string('email')->nullable()->change();
            $table->unique('nik', 'users_nik_unique');
            $table->string('no_hp', 15)->nullable()->unique('users_no_hp_unique');
            $table->string('desa')->nullable();
            $table->string('role')->default('petani');
            $table->boolean('is_active')->default(true);
            $table->timestamp('no_hp_verified_at')->nullable();
            $table->timestamp('wa_otp_consent_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('users')->whereNotNull('no_hp')->exists()) {
            throw new RuntimeException('Farmer accounts exist; use a forward migration instead of rolling back registration fields.');
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_no_hp_unique');
            $table->dropUnique('users_nik_unique');
            $table->dropColumn([
                'no_hp',
                'desa',
                'role',
                'is_active',
                'no_hp_verified_at',
                'wa_otp_consent_at',
            ]);
            $table->char('nik')->nullable()->change();
            $table->string('email')->nullable(false)->change();
        });
    }
};
