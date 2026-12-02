<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\VillageTariff;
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
        $effectiveDateRule = Rule::unique('village_tariffs', 'effective_from')
            ->where(fn ($query) => $query->where('village', $request->input('village')));

        if ($tariff) {
            $effectiveDateRule->ignore($tariff);
        }

        return [
            'village' => ['required', Rule::in(config('farmer.villages'))],
            'price_per_bag' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'effective_from' => [
                'required',
                'date',
                $effectiveDateRule,
            ],
        ];
    }
}
