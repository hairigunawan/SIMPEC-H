<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const ASSIGNMENT_FOREIGN_KEYS = [
        'pengawas_id' => 'harvest_requests_supervisor_id_foreign',
        'operator_id' => 'harvest_requests_operator_id_foreign',
        'pembantu_id' => 'harvest_requests_helper_id_foreign',
        'alat_id' => 'harvest_requests_machine_id_foreign',
    ];

    public function up(): void
    {
        Schema::table('tutup_hari_kerja', function (Blueprint $table) {
            $table->renameColumn('latitude', 'lintang');
            $table->renameColumn('longitude', 'bujur');
        });

        Schema::table('tutup_hari_kerja', function (Blueprint $table) {
            $table->decimal('lintang', 10, 7)->nullable(false)->change();
            $table->decimal('bujur', 10, 7)->nullable(false)->change();
        });

        Schema::table('lahan', function (Blueprint $table) {
            $table->renameColumn('latitude', 'lintang');
            $table->renameColumn('longitude', 'bujur');
        });

        Schema::table('transaksi_penyewaan', function (Blueprint $table) {
            $table->dropColumn('berat_panen_kg');
        });

        $this->dropAssignmentForeignKeys();

        Schema::table('pengajuan_penyewaan', function (Blueprint $table) {
            foreach (self::ASSIGNMENT_FOREIGN_KEYS as $column => $constraint) {
                $table->foreign($column, $constraint)
                    ->references('id')
                    ->on($column === 'alat_id' ? 'alat_combine_harvester' : 'pengguna')
                    ->restrictOnDelete();
            }
        });
    }

    public function down(): void
    {
        $this->dropAssignmentForeignKeys();

        Schema::table('pengajuan_penyewaan', function (Blueprint $table) {
            foreach (self::ASSIGNMENT_FOREIGN_KEYS as $column => $constraint) {
                $table->foreign($column, $constraint)
                    ->references('id')
                    ->on($column === 'alat_id' ? 'alat_combine_harvester' : 'pengguna')
                    ->nullOnDelete();
            }
        });

        Schema::table('transaksi_penyewaan', function (Blueprint $table) {
            $table->decimal('berat_panen_kg', 12, 2)->default(0);
        });

        Schema::table('lahan', function (Blueprint $table) {
            $table->renameColumn('lintang', 'latitude');
            $table->renameColumn('bujur', 'longitude');
        });

        Schema::table('tutup_hari_kerja', function (Blueprint $table) {
            $table->decimal('lintang', 10, 7)->nullable()->change();
            $table->decimal('bujur', 10, 7)->nullable()->change();
        });

        Schema::table('tutup_hari_kerja', function (Blueprint $table) {
            $table->renameColumn('lintang', 'latitude');
            $table->renameColumn('bujur', 'longitude');
        });
    }

    private function dropAssignmentForeignKeys(): void
    {
        $columns = array_keys(self::ASSIGNMENT_FOREIGN_KEYS);

        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            Schema::table('pengajuan_penyewaan', function (Blueprint $table) use ($columns) {
                foreach ($columns as $column) {
                    $table->dropForeign([$column]);
                }
            });

            return;
        }

        Schema::table('pengajuan_penyewaan', function (Blueprint $table) {
            foreach (self::ASSIGNMENT_FOREIGN_KEYS as $constraint) {
                $table->dropForeign($constraint);
            }
        });
    }
};
