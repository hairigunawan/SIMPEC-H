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
            'machines' => Machine::query()->orderBy('unit_code')->paginate(20),
            'statuses' => $this->statuses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'unit_code' => ['required', 'string', 'max:64', 'unique:machines,unit_code'],
            'name' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'machine_serial_number' => ['nullable', 'string', 'max:255'],
            'chassis_serial_number' => ['nullable', 'string', 'max:255'],
            'acquisition_year' => ['nullable', 'integer', 'digits:4', 'min:1900', 'max:'.now()->year],
            'acquisition_source' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys($this->statuses()))],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        Machine::query()->create($validated);

        return redirect()->route('admin.machines.index')->with('status', 'Alat berhasil ditambahkan.');
    }

    public function update(Request $request, Machine $machine): RedirectResponse
    {
        $validated = $request->validate([
            'unit_code' => ['required', 'string', 'max:64', Rule::unique('machines', 'unit_code')->ignore($machine)],
            'name' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'machine_serial_number' => ['nullable', 'string', 'max:255'],
            'chassis_serial_number' => ['nullable', 'string', 'max:255'],
            'acquisition_year' => ['nullable', 'integer', 'digits:4', 'min:1900', 'max:'.now()->year],
            'acquisition_source' => ['nullable', 'string', 'max:255'],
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
