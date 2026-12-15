<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $query = $this->paidRentals($filters['year'], $filters['village'] ?? null, $filters['search']);
        $summary = (clone $query)
            ->selectRaw('COUNT(*) AS rental_count, COALESCE(SUM(bag_count), 0) AS total_bags, COALESCE(SUM(total_amount), 0) AS total_income')
            ->first();

        return view('admin.reports.index', [
            'rentals' => $query
                ->with(['farmer', 'supervisor', 'operator', 'helper', 'machine', 'paymentVerifier'])
                ->latest('harvest_date')
                ->latest('id')
                ->paginate(20)
                ->withQueryString(),
            'summary' => $summary,
            'year' => $filters['year'],
            'yearOptions' => range(now()->year, 2000),
            'village' => $filters['village'] ?? '',
            'villages' => config('farmer.villages'),
            'search' => $filters['search'],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $query = $this->paidRentals($filters['year'], $filters['village'] ?? null, $filters['search'])
            ->with(['farmer', 'supervisor', 'operator', 'helper', 'machine', 'paymentVerifier']);

        return response()->streamDownload(function () use ($query): void {
            $stream = fopen('php://output', 'w');

            if ($stream === false) {
                throw new \RuntimeException('Tidak dapat membuka aliran untuk ekspor laporan.');
            }

            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, [
                'Tanggal panen',
                'Desa',
                'Nama petani',
                'NIK',
                'Nomor HP',
                'Hasil panen (kg)',
                'Jumlah karung',
                'Tarif per karung (Rp)',
                'Total biaya (Rp)',
                'Pengawas',
                'Operator',
                'Pembantu operator',
                'Alat',
                'Diverifikasi oleh',
                'Waktu lunas',
            ], ',', '"', '');

            $query->chunkById(500, function ($rentals) use ($stream): void {
                foreach ($rentals as $rental) {
                    $row = [
                        $rental->harvest_date->format('Y-m-d'),
                        $rental->village,
                        $rental->farmer->nama_lengkap,
                        $rental->farmer->nik,
                        $rental->farmer->no_hp,
                        $rental->harvest_kg,
                        $rental->bag_count,
                        $rental->price_per_bag,
                        $rental->total_amount,
                        $rental->supervisor->nama_lengkap,
                        $rental->operator->nama_lengkap,
                        $rental->helper->nama_lengkap,
                        $rental->machine->name,
                        $rental->paymentVerifier?->nama_lengkap,
                        $rental->paid_at?->format('Y-m-d H:i:s'),
                    ];
                    $row = array_map(fn (mixed $value): string => $this->escapeCsvCell((string) ($value ?? '')), $row);

                    fputcsv($stream, $row, ',', '"', '');
                }
            });

            fclose($stream);
        }, sprintf('laporan-panen-%d.csv', $filters['year']), [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{year: int, village?: string, search: string}
     */
    private function validatedFilters(Request $request): array
    {
        $request->merge(['year' => $request->input('year', now()->year)]);

        $validated = $request->validate([
            'year' => ['required', 'integer', 'between:2000,2100'],
            'village' => ['nullable', Rule::in(config('farmer.villages'))],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        return [
            'year' => (int) $validated['year'],
            ...(! empty($validated['village']) ? ['village' => $validated['village']] : []),
            'search' => trim($validated['search'] ?? ''),
        ];
    }

    /**
     * @return Builder<Rental>
     */
    private function paidRentals(int $year, ?string $village, string $search = ''): Builder
    {
        $numericSearch = preg_match('/^(?:SWH-)?0*(\d+)$/i', $search, $matches) === 1
            ? (int) $matches[1]
            : null;

        return Rental::query()
            ->where('payment_status', Rental::PAYMENT_PAID)
            ->whereBetween('harvest_date', [sprintf('%d-01-01', $year), sprintf('%d-12-31', $year)])
            ->when($village, fn (Builder $query) => $query->where('village', $village))
            ->when($search !== '', function (Builder $query) use ($numericSearch, $search): void {
                $query->where(function (Builder $query) use ($numericSearch, $search): void {
                    $query->where('village', 'like', '%'.$search.'%')
                        ->orWhereHas('farmer', fn (Builder $farmerQuery) => $farmerQuery
                            ->where('nama_lengkap', 'like', '%'.$search.'%')
                            ->orWhere('desa', 'like', '%'.$search.'%'));

                    if ($numericSearch !== null) {
                        $query->orWhere('id', $numericSearch);
                    }
                });
            });
    }

    private function escapeCsvCell(string $value): string
    {
        return preg_match('/^[\s=+\-@＝＋－＠]/u', $value) === 1 ? "'".$value : $value;
    }
}
