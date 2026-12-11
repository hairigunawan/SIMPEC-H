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
        Schema::table('village_tariffs', function (Blueprint $table) {
            $table->unsignedBigInteger('supervisor_share')->default(0)->after('price_per_bag');
            $table->unsignedBigInteger('operator_share')->default(0)->after('supervisor_share');
            $table->unsignedBigInteger('helper_share')->default(0)->after('operator_share');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('village_tariffs', function (Blueprint $table) {
            $table->dropColumn(['supervisor_share', 'operator_share', 'helper_share']);
        });
    }
};
