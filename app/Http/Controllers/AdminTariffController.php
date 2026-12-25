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
                ->orderBy('desa')
                ->orderByDesc('berlaku_mulai')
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
            'dibuat_oleh' => $creator->id,
        ]);

        return redirect()->route('admin.tariffs.index')->with('status', 'Tarif baru berhasil disimpan.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(Request $request, ?VillageTariff $tariff = null): array
    {
        return [
            'desa' => ['required', Rule::in(config('farmer.villages'))],
            'harga_per_karung' => [
                'required',
                'integer',
                'min:1',
                'max:1000000000',
                function (string $attribute, mixed $value, Closure $fail) use ($request): void {
                    $shares = (int) $request->input('bagian_pengawas')
                        + (int) $request->input('bagian_operator')
                        + (int) $request->input('bagian_pembantu');

                    if ($shares > (int) $value) {
                        $fail('Total bagian pengawas, operator, dan pengarungan tidak boleh melebihi tarif per karung.');
                    }
                },
            ],
            'bagian_pengawas' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'bagian_operator' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'bagian_pembantu' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'berlaku_mulai' => [
                'required',
                'date',
                function (string $attribute, mixed $value, Closure $fail) use ($request, $tariff): void {
                    $exists = VillageTariff::query()
                        ->where('desa', $request->input('desa'))
                        ->whereDate('berlaku_mulai', $value)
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
