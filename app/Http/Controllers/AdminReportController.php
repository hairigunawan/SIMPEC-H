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
        $query = $this->paidRentals($filters['year'], $filters['desa'] ?? null, $filters['search']);
        $summary = (clone $query)
            ->selectRaw('COUNT(*) AS rental_count, COALESCE(SUM(jumlah_karung), 0) AS total_bags, COALESCE(SUM(total_biaya), 0) AS total_income')
            ->first();

        return view('admin.reports.index', [
            'rentals' => $query
                ->with(['farmer', 'supervisor', 'operator', 'helper', 'machine', 'paymentVerifier'])
                ->latest('tanggal_panen')
                ->latest('id')
                ->paginate(20)
                ->withQueryString(),
            'summary' => $summary,
            'year' => $filters['year'],
            'yearOptions' => range(now()->year, 2000),
            'desa' => $filters['desa'] ?? '',
            'villages' => config('farmer.villages'),
            'search' => $filters['search'],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $query = $this->paidRentals($filters['year'], $filters['desa'] ?? null, $filters['search'])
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
                        $rental->tanggal_panen->format('Y-m-d'),
                        $rental->desa,
                        $rental->farmer->nama_lengkap,
                        $rental->farmer->nik,
                        $rental->farmer->no_hp,
                        $rental->jumlah_karung,
                        $rental->harga_per_karung,
                        $rental->total_biaya,
                        $rental->supervisor->nama_lengkap,
                        $rental->operator->nama_lengkap,
                        $rental->helper->nama_lengkap,
                        $rental->machine->nama,
                        $rental->paymentVerifier?->nama_lengkap,
                        $rental->dibayar_pada?->format('Y-m-d H:i:s'),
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
     * @return array{year: int, desa?: string, search: string}
     */
    private function validatedFilters(Request $request): array
    {
        $request->merge(['year' => $request->input('year', now()->year)]);

        $validated = $request->validate([
            'year' => ['required', 'integer', 'between:2000,2100'],
            'desa' => ['nullable', Rule::in(config('farmer.villages'))],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        return [
            'year' => (int) $validated['year'],
            ...(! empty($validated['desa']) ? ['desa' => $validated['desa']] : []),
            'search' => trim($validated['search'] ?? ''),
        ];
    }

    /**
     * @return Builder<Rental>
     */
    private function paidRentals(int $year, ?string $desa, string $search = ''): Builder
    {
        $numericSearch = preg_match('/^(?:SWH-)?0*(\d+)$/i', $search, $matches) === 1
            ? (int) $matches[1]
            : null;

        return Rental::query()
            ->where('status_pembayaran', Rental::PAYMENT_PAID)
            ->whereBetween('tanggal_panen', [sprintf('%d-01-01', $year), sprintf('%d-12-31', $year)])
            ->when($desa, fn (Builder $query) => $query->where('desa', $desa))
            ->when($search !== '', function (Builder $query) use ($numericSearch, $search): void {
                $query->where(function (Builder $query) use ($numericSearch, $search): void {
                    $query->where('desa', 'like', '%'.$search.'%')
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
