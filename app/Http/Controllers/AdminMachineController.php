<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminMachineController extends Controller
{
    public function index(): View
    {
        return view('admin.machines.index', [
            'machines' => Machine::query()->orderBy('asset_code')->paginate(20),
            'statuses' => $this->statuses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asset_code' => ['required', 'string', 'max:64', 'unique:machines,asset_code'],
            'name' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys($this->statuses()))],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        Machine::query()->create($validated);

        return redirect()->route('admin.machines.index')->with('status', 'Alat berhasil ditambahkan.');
    }

    public function update(Request $request, Machine $machine): RedirectResponse
    {
        $validated = $request->validate([
            'asset_code' => ['required', 'string', 'max:64', Rule::unique('machines', 'asset_code')->ignore($machine)],
            'name' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys($this->statuses()))],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $machine->update($validated);

        return redirect()->route('admin.machines.index')->with('status', 'Data alat berhasil diperbarui.');
    }

    /**
     * @return array<string, string>
     */
    private function statuses(): array
    {
        return [
            Machine::STATUS_AVAILABLE => 'Tersedia',
            Machine::STATUS_MAINTENANCE => 'Perawatan',
            Machine::STATUS_INACTIVE => 'Tidak aktif',
        ];
    }
}
