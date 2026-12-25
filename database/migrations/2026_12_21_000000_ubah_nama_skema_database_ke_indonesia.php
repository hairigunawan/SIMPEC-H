`<?php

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
        Schema::rename('users', 'pengguna');
        Schema::rename('password_reset_challenges', 'tantangan_reset_password');
        Schema::rename('village_tariffs', 'tarif_desa');
        Schema::rename('machines', 'alat');
        Schema::rename('rentals', 'penyewaan');
        Schema::rename('harvest_requests', 'permintaan_panen');
        Schema::rename('machine_expenses', 'pengeluaran_alat');
        Schema::rename('activity_logs', 'log_aktivitas');

        Schema::table('pengguna', function (Blueprint $table) {
            $table->renameColumn('role', 'peran');
            $table->renameColumn('is_active', 'aktif');
            $table->renameColumn('no_hp_verified_at', 'no_hp_terverifikasi_pada');
            $table->renameColumn('wa_otp_consent_at', 'persetujuan_otp_wa_pada');
            $table->renameColumn('latitude', 'lintang');
            $table->renameColumn('longitude', 'bujur');
        });

        Schema::table('tantangan_reset_password', function (Blueprint $table) {
            $table->renameColumn('user_id', 'pengguna_id');
            $table->renameColumn('token_hash', 'hash_token');
            $table->renameColumn('otp_hash', 'hash_otp');
            $table->renameColumn('attempts', 'percobaan');
            $table->renameColumn('expires_at', 'kedaluwarsa_pada');
        });

        Schema::table('tarif_desa', function (Blueprint $table) {
            $table->renameColumn('village', 'desa');
            $table->renameColumn('price_per_bag', 'harga_per_karung');
            $table->renameColumn('effective_from', 'berlaku_mulai');
            $table->renameColumn('created_by', 'dibuat_oleh');
            $table->renameColumn('supervisor_share', 'bagian_pengawas');
            $table->renameColumn('operator_share', 'bagian_operator');
            $table->renameColumn('helper_share', 'bagian_pembantu');
        });

        Schema::table('alat', function (Blueprint $table) {
            $table->renameColumn('unit_code', 'kode_unit');
            $table->renameColumn('name', 'nama');
            $table->renameColumn('machine_serial_number', 'nomor_seri_mesin');
            $table->renameColumn('chassis_serial_number', 'nomor_seri_rangka');
            $table->renameColumn('acquisition_year', 'tahun_perolehan');
            $table->renameColumn('acquisition_source', 'sumber_perolehan');
            $table->renameColumn('notes', 'catatan');
            $table->renameColumn('pool_latitude', 'lintang_pangkalan');
            $table->renameColumn('pool_longitude', 'bujur_pangkalan');
        });

        Schema::table('penyewaan', function (Blueprint $table) {
            $table->renameColumn('harvest_request_id', 'permintaan_panen_id');
            $table->renameColumn('farmer_id', 'petani_id');
            $table->renameColumn('village_tariff_id', 'tarif_desa_id');
            $table->renameColumn('supervisor_id', 'pengawas_id');
            $table->renameColumn('helper_id', 'pembantu_id');
            $table->renameColumn('machine_id', 'alat_id');
            $table->renameColumn('created_by', 'dibuat_oleh');
            $table->renameColumn('village', 'desa');
            $table->renameColumn('harvest_date', 'tanggal_panen');
            $table->renameColumn('harvest_kg', 'berat_panen_kg');
            $table->renameColumn('bag_count', 'jumlah_karung');
            $table->renameColumn('price_per_bag', 'harga_per_karung');
            $table->renameColumn('total_amount', 'total_biaya');
            $table->renameColumn('payment_status', 'status_pembayaran');
            $table->renameColumn('payment_expires_at', 'kedaluwarsa_pembayaran_pada');
            $table->renameColumn('paid_by', 'dibayar_oleh');
            $table->renameColumn('paid_at', 'dibayar_pada');
            $table->renameColumn('completed_at', 'selesai_pada');
            $table->renameColumn('notes', 'catatan');
        });

        Schema::table('permintaan_panen', function (Blueprint $table) {
            $table->renameColumn('farmer_id', 'petani_id');
            $table->renameColumn('village', 'desa');
            $table->renameColumn('preferred_date', 'tanggal_diinginkan');
            $table->renameColumn('estimated_kg', 'perkiraan_kg');
            $table->renameColumn('estimated_bag_count', 'perkiraan_jumlah_karung');
            $table->renameColumn('notes', 'catatan');
            $table->renameColumn('supervisor_id', 'pengawas_id');
            $table->renameColumn('helper_id', 'pembantu_id');
            $table->renameColumn('machine_id', 'alat_id');
            $table->renameColumn('scheduled_at', 'dijadwalkan_pada');
            $table->renameColumn('agreed_at', 'disepakati_pada');
            $table->renameColumn('decision_notes', 'catatan_keputusan');
        });

        Schema::table('pengeluaran_alat', function (Blueprint $table) {
            $table->renameColumn('machine_id', 'alat_id');
            $table->renameColumn('rental_id', 'penyewaan_id');
            $table->renameColumn('type', 'jenis');
            $table->renameColumn('expense_date', 'tanggal_pengeluaran');
            $table->renameColumn('amount', 'jumlah');
            $table->renameColumn('description', 'deskripsi');
            $table->renameColumn('created_by', 'dibuat_oleh');
            $table->renameColumn('receipt_path', 'path_bukti');
        });

        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->renameColumn('user_id', 'pengguna_id');
            $table->renameColumn('action', 'aksi');
            $table->renameColumn('subject_type', 'tipe_subjek');
            $table->renameColumn('subject_id', 'id_subjek');
            $table->renameColumn('subject_label', 'label_subjek');
            $table->renameColumn('description', 'deskripsi');
            $table->renameColumn('changes', 'perubahan');
            $table->renameColumn('ip_address', 'alamat_ip');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->renameColumn('peran', 'role');
            $table->renameColumn('aktif', 'is_active');
            $table->renameColumn('no_hp_terverifikasi_pada', 'no_hp_verified_at');
            $table->renameColumn('persetujuan_otp_wa_pada', 'wa_otp_consent_at');
            $table->renameColumn('lintang', 'latitude');
            $table->renameColumn('bujur', 'longitude');
        });

        Schema::table('tantangan_reset_password', function (Blueprint $table) {
            $table->renameColumn('pengguna_id', 'user_id');
            $table->renameColumn('hash_token', 'token_hash');
            $table->renameColumn('hash_otp', 'otp_hash');
            $table->renameColumn('percobaan', 'attempts');
            $table->renameColumn('kedaluwarsa_pada', 'expires_at');
        });

        Schema::table('tarif_desa', function (Blueprint $table) {
            $table->renameColumn('desa', 'village');
            $table->renameColumn('harga_per_karung', 'price_per_bag');
            $table->renameColumn('berlaku_mulai', 'effective_from');
            $table->renameColumn('dibuat_oleh', 'created_by');
            $table->renameColumn('bagian_pengawas', 'supervisor_share');
            $table->renameColumn('bagian_operator', 'operator_share');
            $table->renameColumn('bagian_pembantu', 'helper_share');
        });

        Schema::table('alat', function (Blueprint $table) {
            $table->renameColumn('kode_unit', 'unit_code');
            $table->renameColumn('nama', 'name');
            $table->renameColumn('nomor_seri_mesin', 'machine_serial_number');
            $table->renameColumn('nomor_seri_rangka', 'chassis_serial_number');
            $table->renameColumn('tahun_perolehan', 'acquisition_year');
            $table->renameColumn('sumber_perolehan', 'acquisition_source');
            $table->renameColumn('catatan', 'notes');
            $table->renameColumn('lintang_pangkalan', 'pool_latitude');
            $table->renameColumn('bujur_pangkalan', 'pool_longitude');
        });

        Schema::table('penyewaan', function (Blueprint $table) {
            $table->renameColumn('permintaan_panen_id', 'harvest_request_id');
            $table->renameColumn('petani_id', 'farmer_id');
            $table->renameColumn('tarif_desa_id', 'village_tariff_id');
            $table->renameColumn('pengawas_id', 'supervisor_id');
            $table->renameColumn('pembantu_id', 'helper_id');
            $table->renameColumn('alat_id', 'machine_id');
            $table->renameColumn('dibuat_oleh', 'created_by');
            $table->renameColumn('desa', 'village');
            $table->renameColumn('tanggal_panen', 'harvest_date');
            $table->renameColumn('berat_panen_kg', 'harvest_kg');
            $table->renameColumn('jumlah_karung', 'bag_count');
            $table->renameColumn('harga_per_karung', 'price_per_bag');
            $table->renameColumn('total_biaya', 'total_amount');
            $table->renameColumn('status_pembayaran', 'payment_status');
            $table->renameColumn('kedaluwarsa_pembayaran_pada', 'payment_expires_at');
            $table->renameColumn('dibayar_oleh', 'paid_by');
            $table->renameColumn('dibayar_pada', 'paid_at');
            $table->renameColumn('selesai_pada', 'completed_at');
            $table->renameColumn('catatan', 'notes');
        });

        Schema::table('permintaan_panen', function (Blueprint $table) {
            $table->renameColumn('petani_id', 'farmer_id');
            $table->renameColumn('desa', 'village');
            $table->renameColumn('tanggal_diinginkan', 'preferred_date');
            $table->renameColumn('perkiraan_kg', 'estimated_kg');
            $table->renameColumn('perkiraan_jumlah_karung', 'estimated_bag_count');
            $table->renameColumn('catatan', 'notes');
            $table->renameColumn('pengawas_id', 'supervisor_id');
            $table->renameColumn('pembantu_id', 'helper_id');
            $table->renameColumn('alat_id', 'machine_id');
            $table->renameColumn('dijadwalkan_pada', 'scheduled_at');
            $table->renameColumn('disepakati_pada', 'agreed_at');
            $table->renameColumn('catatan_keputusan', 'decision_notes');
        });

        Schema::table('pengeluaran_alat', function (Blueprint $table) {
            $table->renameColumn('alat_id', 'machine_id');
            $table->renameColumn('penyewaan_id', 'rental_id');
            $table->renameColumn('jenis', 'type');
            $table->renameColumn('tanggal_pengeluaran', 'expense_date');
            $table->renameColumn('jumlah', 'amount');
            $table->renameColumn('deskripsi', 'description');
            $table->renameColumn('dibuat_oleh', 'created_by');
            $table->renameColumn('path_bukti', 'receipt_path');
        });

        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->renameColumn('pengguna_id', 'user_id');
            $table->renameColumn('aksi', 'action');
            $table->renameColumn('tipe_subjek', 'subject_type');
            $table->renameColumn('id_subjek', 'subject_id');
            $table->renameColumn('label_subjek', 'subject_label');
            $table->renameColumn('deskripsi', 'description');
            $table->renameColumn('perubahan', 'changes');
            $table->renameColumn('alamat_ip', 'ip_address');
        });

        Schema::rename('log_aktivitas', 'activity_logs');
        Schema::rename('pengeluaran_alat', 'machine_expenses');
        Schema::rename('permintaan_panen', 'harvest_requests');
        Schema::rename('penyewaan', 'rentals');
        Schema::rename('alat', 'machines');
        Schema::rename('tarif_desa', 'village_tariffs');
        Schema::rename('tantangan_reset_password', 'password_reset_challenges');
        Schema::rename('pengguna', 'users');
    }
};
