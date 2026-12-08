<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'action' => ['nullable', Rule::in([
                ActivityLog::ACTION_CREATED,
                ActivityLog::ACTION_UPDATED,
                ActivityLog::ACTION_DELETED,
            ])],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($filters['search'] ?? '');

        $logs = ActivityLog::query()
            ->with('user')
            ->when($filters['action'] ?? null, fn (Builder $query, string $action): Builder => $query->where('action', $action))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('description', 'like', '%'.$search.'%')
                        ->orWhere('subject_label', 'like', '%'.$search.'%')
                        ->orWhereHas('user', fn (Builder $query): Builder => $query->where('nama_lengkap', 'like', '%'.$search.'%'));
                });
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.activity-logs.index', [
            'logs' => $logs,
            'action' => $filters['action'] ?? '',
            'search' => $search,
            'actions' => [
                ActivityLog::ACTION_CREATED => 'Dibuat',
                ActivityLog::ACTION_UPDATED => 'Diperbarui',
                ActivityLog::ACTION_DELETED => 'Dihapus',
            ],
        ]);
    }
}
