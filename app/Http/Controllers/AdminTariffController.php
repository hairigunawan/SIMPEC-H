<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\VillageTariff;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminTariffController extends Controller
{
    public function index(): View
    {
        return view('admin.tariffs.index', [
            'tariffs' => VillageTariff::query()
                ->with('creator')
                ->orderBy('village')
                ->orderByDesc('effective_from')
                ->paginate(20),
            'villages' => config('farmer.villages'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules($request));

        $creator = $request->user();
        abort_unless($creator instanceof User, 403);

        VillageTariff::query()->create([
            ...$validated,
            'created_by' => $creator->id,
        ]);

        return redirect()->route('admin.tariffs.index')->with('status', 'Tarif baru berhasil disimpan.');
    }

    public function update(Request $request, VillageTariff $tariff): RedirectResponse
    {
        $tariff->update($request->validate($this->rules($request, $tariff)));

        return redirect()->route('admin.tariffs.index')->with('status', 'Tarif berhasil diperbarui tanpa mengubah biaya penyewaan yang sudah tercatat.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(Request $request, ?VillageTariff $tariff = null): array
    {
        return [
            'village' => ['required', Rule::in(config('farmer.villages'))],
            'price_per_bag' => [
                'required',
                'integer',
                'min:1',
                'max:1000000000',
                function (string $attribute, mixed $value, Closure $fail) use ($request): void {
                    $shares = (int) $request->input('supervisor_share')
                        + (int) $request->input('operator_share')
                        + (int) $request->input('helper_share');

                    if ($shares > (int) $value) {
                        $fail('Total bagian pengawas, operator, dan pengarungan tidak boleh melebihi tarif per karung.');
                    }
                },
            ],
            'supervisor_share' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'operator_share' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'helper_share' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'effective_from' => [
                'required',
                'date',
                function (string $attribute, mixed $value, Closure $fail) use ($request, $tariff): void {
                    $exists = VillageTariff::query()
                        ->where('village', $request->input('village'))
                        ->whereDate('effective_from', $value)
                        ->when($tariff, fn ($query) => $query->whereKeyNot($tariff->getKey()))
                        ->exists();

                    if ($exists) {
                        $fail('Tarif untuk desa dan tanggal efektif tersebut sudah ada.');
                    }
                },
            ],
        ];
    }
}
