<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\HarvestRequest;
use App\Models\Machine;
use App\Models\Rental;
use App\Models\TutupHariKerja;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class ActivityLogObserver
{
    /**
     * @var array<string, string>
     */
    private const ACTION_LABELS = [
        ActivityLog::ACTION_CREATED => 'Menambah',
        ActivityLog::ACTION_UPDATED => 'Memperbarui',
        ActivityLog::ACTION_DELETED => 'Menghapus',
    ];

    /**
     * @var array<string, string>
     */
    private const SUBJECT_LABELS = [
        User::class => 'akun',
        Machine::class => 'alat',
        VillageTariff::class => 'tarif',
        Rental::class => 'penyewaan',
        HarvestRequest::class => 'pengajuan panen',
        TutupHariKerja::class => 'tutup hari kerja',
    ];

    /**
     * @var array<int, string>
     */
    private const SENSITIVE_ATTRIBUTES = [
        'password',
        'remember_token',
        'otp_code',
        'otp_hash',
        'wa_otp_code',
        'wa_otp_hash',
    ];

    public function created(Model $model): void
    {
        $this->record(ActivityLog::ACTION_CREATED, $model);
    }

    public function updated(Model $model): void
    {
        $this->record(ActivityLog::ACTION_UPDATED, $model);
    }

    public function deleted(Model $model): void
    {
        $this->record(ActivityLog::ACTION_DELETED, $model);
    }

    private function record(string $aksi, Model $model): void
    {
        $userId = Auth::id();

        if ($userId === null) {
            return;
        }

        ActivityLog::query()->create([
            'pengguna_id' => $userId,
            'aksi' => $aksi,
            'tipe_subjek' => $model::class,
            'id_subjek' => $model->getKey(),
            'label_subjek' => $this->label($model),
            'deskripsi' => $this->deskripsi($aksi, $model),
            'perubahan' => $aksi === ActivityLog::ACTION_UPDATED ? $this->perubahan($model) : null,
            'alamat_ip' => app()->runningInConsole() ? null : request()->ip(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function perubahan(Model $model): array
    {
        return Arr::except($model->getChanges(), self::SENSITIVE_ATTRIBUTES);
    }

    private function label(Model $model): string
    {
        return match (true) {
            $model instanceof User => (string) $model->nama_lengkap,
            $model instanceof Machine => trim($model->kode_unit.' '.$model->nama),
            $model instanceof VillageTariff => $model->desa.' - '.$model->berlaku_mulai?->format('Y-m-d'),
            $model instanceof Rental => 'SWH-'.str_pad((string) $model->getKey(), 5, '0', STR_PAD_LEFT),
            $model instanceof HarvestRequest => 'Pengajuan '.$model->farmer?->nama_lengkap,
            $model instanceof TutupHariKerja => 'Tutup hari kerja '.$model->tanggal?->format('Y-m-d'),
            default => class_basename($model).' #'.$model->getKey(),
        };
    }

    private function deskripsi(string $aksi, Model $model): string
    {
        if (
            $model instanceof Rental
            && $aksi === ActivityLog::ACTION_UPDATED
            && $model->wasChanged('status_pembayaran')
            && $model->status_pembayaran === Rental::PAYMENT_PAID
        ) {
            return 'Memverifikasi pembayaran penyewaan';
        }

        return self::ACTION_LABELS[$aksi].' '.self::SUBJECT_LABELS[$model::class];
    }
}
