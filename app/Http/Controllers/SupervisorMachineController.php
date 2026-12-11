<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\MachineExpense;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupervisorMachineController extends Controller
{
    public function index(): View
    {
        return view('supervisor.machines.index', [
            'machines' => Machine::query()->orderBy('unit_code')->paginate(20),
            'expenses' => MachineExpense::query()->with(['machine', 'creator'])->latest('expense_date')->latest('id')->limit(20)->get(),
        ]);
    }

    public function updateStatus(Request $request, Machine $machine): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Machine::STATUS_AVAILABLE,
                Machine::STATUS_MAINTENANCE,
                Machine::STATUS_INACTIVE,
            ])],
        ]);

        $machine->update($validated);

        return back()->with('status', 'Status alat berhasil diperbarui.');
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'machine_id' => ['nullable', 'exists:machines,id'],
            'type' => ['required', Rule::in([MachineExpense::TYPE_REPAIR, MachineExpense::TYPE_MOBILIZATION])],
            'expense_date' => ['required', 'date', 'before_or_equal:today'],
            'amount' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        MachineExpense::query()->create([
            ...$validated,
            'created_by' => $user->id,
        ]);

        return back()->with('status', 'Biaya alat berhasil dicatat.');
    }
}
