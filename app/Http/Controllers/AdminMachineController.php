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
            'machines' => Machine::query()->orderBy('kode_unit')->paginate(20),
            'statuses' => $this->statuses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_unit' => ['required', 'string', 'max:64', 'unique:alat_combine_harvester,kode_unit'],
            'nama' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'nomor_seri_mesin' => ['nullable', 'string', 'max:255'],
            'nomor_seri_rangka' => ['nullable', 'string', 'max:255'],
            'tahun_perolehan' => ['nullable', 'integer', 'digits:4', 'min:1900', 'max:'.now()->year],
            'sumber_perolehan' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys($this->statuses()))],
            'lintang_pangkalan' => ['nullable', 'required_with:bujur_pangkalan', 'numeric', 'decimal:0,8', 'between:-90,90'],
            'bujur_pangkalan' => ['nullable', 'required_with:lintang_pangkalan', 'numeric', 'decimal:0,8', 'between:-180,180'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ]);

        Machine::query()->create($validated);

        return redirect()->route('admin.machines.index')->with('status', 'Alat berhasil ditambahkan.');
    }

    public function update(Request $request, Machine $machine): RedirectResponse
    {
        $validated = $request->validate([
            'kode_unit' => ['required', 'string', 'max:64', Rule::unique('alat_combine_harvester', 'kode_unit')->ignore($machine)],
            'nama' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'nomor_seri_mesin' => ['nullable', 'string', 'max:255'],
            'nomor_seri_rangka' => ['nullable', 'string', 'max:255'],
            'tahun_perolehan' => ['nullable', 'integer', 'digits:4', 'min:1900', 'max:'.now()->year],
            'sumber_perolehan' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys($this->statuses()))],
            'lintang_pangkalan' => ['nullable', 'required_with:bujur_pangkalan', 'numeric', 'decimal:0,8', 'between:-90,90'],
            'bujur_pangkalan' => ['nullable', 'required_with:lintang_pangkalan', 'numeric', 'decimal:0,8', 'between:-180,180'],
            'catatan' => ['nullable', 'string', 'max:5000'],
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
