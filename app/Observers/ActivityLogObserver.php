<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\HarvestRequest;
use App\Models\Machine;
use App\Models\MachineExpense;
use App\Models\Rental;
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
        MachineExpense::class => 'biaya alat',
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

    private function record(string $action, Model $model): void
    {
        $userId = Auth::id();

        if ($userId === null) {
            return;
        }

        ActivityLog::query()->create([
            'user_id' => $userId,
            'action' => $action,
            'subject_type' => $model::class,
            'subject_id' => $model->getKey(),
            'subject_label' => $this->label($model),
            'description' => $this->description($action, $model),
            'changes' => $action === ActivityLog::ACTION_UPDATED ? $this->changes($model) : null,
            'ip_address' => app()->runningInConsole() ? null : request()->ip(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function changes(Model $model): array
    {
        return Arr::except($model->getChanges(), self::SENSITIVE_ATTRIBUTES);
    }

    private function label(Model $model): string
    {
        return match (true) {
            $model instanceof User => (string) $model->nama_lengkap,
            $model instanceof Machine => trim($model->unit_code.' '.$model->name),
            $model instanceof VillageTariff => $model->village.' - '.$model->effective_from?->format('Y-m-d'),
            $model instanceof Rental => 'SWH-'.str_pad((string) $model->getKey(), 5, '0', STR_PAD_LEFT),
            $model instanceof HarvestRequest => 'Pengajuan '.$model->farmer?->nama_lengkap,
            $model instanceof MachineExpense => 'Biaya '.$model->expense_date?->format('Y-m-d'),
            default => class_basename($model).' #'.$model->getKey(),
        };
    }

    private function description(string $action, Model $model): string
    {
        if (
            $model instanceof Rental
            && $action === ActivityLog::ACTION_UPDATED
            && $model->wasChanged('payment_status')
            && $model->payment_status === Rental::PAYMENT_PAID
        ) {
            return 'Memverifikasi pembayaran penyewaan';
        }

        return self::ACTION_LABELS[$action].' '.self::SUBJECT_LABELS[$model::class];
    }
}
