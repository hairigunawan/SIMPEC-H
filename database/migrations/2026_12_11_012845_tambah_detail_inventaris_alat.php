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
        Schema::table('machines', function (Blueprint $table) {
            $table->renameColumn('asset_code', 'unit_code');
        });

        Schema::table('machines', function (Blueprint $table) {
            $table->string('machine_serial_number')->nullable()->after('model');
            $table->string('chassis_serial_number')->nullable()->after('machine_serial_number');
            $table->unsignedSmallInteger('acquisition_year')->nullable()->after('chassis_serial_number');
            $table->string('acquisition_source')->nullable()->after('acquisition_year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('machines', function (Blueprint $table) {
            $table->dropColumn([
                'machine_serial_number',
                'chassis_serial_number',
                'acquisition_year',
                'acquisition_source',
            ]);
        });

        Schema::table('machines', function (Blueprint $table) {
            $table->renameColumn('unit_code', 'asset_code');
        });
    }
};
