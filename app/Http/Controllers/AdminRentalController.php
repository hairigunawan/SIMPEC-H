<?php

namespace App\Http\Controllers;

use App\Models\Lahan;
use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use App\Services\HarvestCostService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminRentalController extends Controller
{
    public function __construct(private readonly HarvestCostService $costService) {}

    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $year = $filters['year'];
        $desa = $filters['desa'];
        $status = $filters['status'];
        $search = $filters['search'];

        $query = $this->filteredRentals($filters);

        $stats = (clone $query)
            ->selectRaw('status_pembayaran, COUNT(*) AS cnt, COALESCE(SUM(total_biaya), 0) AS total')
            ->groupBy('status_pembayaran')
            ->get()
            ->keyBy('status_pembayaran');

        $summary = (clone $query)
            ->selectRaw('COUNT(*) AS rental_count, COALESCE(SUM(jumlah_karung), 0) AS total_bags, COALESCE(SUM(total_biaya), 0) AS total_income')
            ->first();

        $rentals = $query
            ->with(['farmer', 'supervisor', 'operator', 'helper', 'machine', 'paymentVerifier'])
            ->latest('tanggal_panen')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.rentals.index', [
            'rentals' => $rentals,
            'summary' => $summary,
            'stats' => $stats,
            'year' => $year,
            'yearOptions' => range(now()->year, 2000),
            'desa' => $desa,
            'status' => $status,
            'search' => $search,
            'villages' => config('farmer.villages'),
            'paymentStatuses' => [
                Rental::PAYMENT_PAID => 'Lunas',
                Rental::PAYMENT_UNPAID => 'Menunggu pembayaran',
                Rental::PAYMENT_FAILED => 'Gagal',
                Rental::PAYMENT_EXPIRED => 'Kedaluwarsa',
            ],
            'farmers' => User::query()->where('peran', User::ROLE_FARMER)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'supervisors' => User::query()->where('peran', User::ROLE_SUPERVISOR)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'operators' => User::query()->where('peran', User::ROLE_OPERATOR)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'helpers' => User::query()->where('peran', User::ROLE_HELPER)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'machines' => Machine::query()->where('status', Machine::STATUS_AVAILABLE)->orderBy('kode_unit')->get(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $query = $this->filteredRentals($filters)
            ->with(['farmer', 'supervisor', 'operator', 'helper', 'machine', 'paymentVerifier'])
            ->latest('tanggal_panen')
            ->latest('id');

        return response()->streamDownload(function () use ($query): void {
            $stream = fopen('php://output', 'w');

            if ($stream === false) {
                throw new \RuntimeException('Tidak dapat membuka aliran untuk ekspor penyewaan.');
            }

            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, [
                'Kode',
                'Tanggal panen',
                'Desa',
                'Nama petani',
                'Nomor HP',
                'Jumlah karung',
                'Tarif per karung (Rp)',
                'Total biaya (Rp)',
                'Status pembayaran',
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
                        'SWH-'.str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT),
                        $rental->tanggal_panen->format('Y-m-d'),
                        $rental->desa,
                        $rental->farmer->nama_lengkap,
                        $rental->farmer->no_hp,
                        $rental->jumlah_karung,
                        $rental->harga_per_karung,
                        $rental->total_biaya,
                        $this->paymentStatusLabel($rental->status_pembayaran),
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
        }, sprintf('data-penyewaan-%d.csv', $filters['year']), [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function create(): View
    {
        return view('admin.rentals.create', [
            'farmers' => User::query()->where('peran', User::ROLE_FARMER)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'lahans' => Lahan::query()
                ->whereNull('diarsipkan_pada')
                ->with('petani')
                ->orderBy('petani_id')
                ->orderBy('nama_lahan')
                ->get(),
            'supervisors' => User::query()->where('peran', User::ROLE_SUPERVISOR)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'operators' => User::query()->where('peran', User::ROLE_OPERATOR)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'helpers' => User::query()->where('peran', User::ROLE_HELPER)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'machines' => Machine::query()->where('status', Machine::STATUS_AVAILABLE)->orderBy('kode_unit')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'petani_id' => ['required', Rule::exists('pengguna', 'id')->where(fn (QueryBuilder $query) => $query->where('peran', User::ROLE_FARMER)->where('aktif', true))],
            'lahan_id' => ['required', 'integer', Rule::exists('lahan', 'id')->where(fn (QueryBuilder $query) => $query->where('petani_id', $request->integer('petani_id'))->whereNull('diarsipkan_pada'))],
            'pengawas_id' => ['required', Rule::exists('pengguna', 'id')->where(fn (QueryBuilder $query) => $query->where('peran', User::ROLE_SUPERVISOR)->where('aktif', true))],
            'operator_id' => ['required', Rule::exists('pengguna', 'id')->where(fn (QueryBuilder $query) => $query->where('peran', User::ROLE_OPERATOR)->where('aktif', true))],
            'pembantu_id' => ['required', Rule::exists('pengguna', 'id')->where(fn (QueryBuilder $query) => $query->where('peran', User::ROLE_HELPER)->where('aktif', true))],
            'alat_id' => ['required', Rule::exists('alat_combine_harvester', 'id')->where(fn (QueryBuilder $query) => $query->where('status', Machine::STATUS_AVAILABLE))],
            'tanggal_panen' => ['required', 'date', 'before_or_equal:today'],
            'jumlah_karung' => ['required', 'integer', 'min:1', 'max:100000'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ], [
            'lahan_id.required' => 'Lahan petani wajib dipilih.',
            'lahan_id.integer' => 'Lahan yang dipilih tidak valid.',
            'lahan_id.exists' => 'Lahan yang dipilih harus milik petani tersebut dan belum diarsipkan.',
        ]);

        $farmer = User::query()->findOrFail($validated['petani_id']);
        $creator = $request->user();

        abort_unless($creator instanceof User, 403);

        if (! $farmer->desa) {
            return back()->withInput()->withErrors([
                'petani_id' => 'Akun petani belum memiliki data desa.',
            ]);
        }

        $tariff = $this->costService->tariffFor($farmer->desa, $validated['tanggal_panen']);

        if (! $tariff) {
            return back()->withInput()->withErrors([
                'tanggal_panen' => 'Belum ada tarif untuk desa petani pada tanggal panen tersebut.',
            ]);
        }

        Rental::query()->create([
            ...$validated,
            'tarif_desa_id' => $tariff->id,
            'dibuat_oleh' => $creator->id,
            'desa' => $farmer->desa,
            'harga_per_karung' => (int) $tariff->harga_per_karung,
            'total_biaya' => $this->costService->total($tariff, (int) $validated['jumlah_karung']),
            'bagian_pengawas' => (int) $tariff->bagian_pengawas,
            'bagian_operator' => (int) $tariff->bagian_operator,
            'bagian_pembantu' => (int) $tariff->bagian_pembantu,
            'bagian_kas_desa' => (int) $tariff->bagian_kas_desa,
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        return redirect()->route('admin.rentals.index')->with('status', 'Data penyewaan berhasil dicatat dan menunggu verifikasi pembayaran pengawas.');
    }

    public function proof(Rental $rental): StreamedResponse
    {
        abort_unless(filled($rental->bukti_foto), 404);
        abort_unless(Storage::disk('local')->exists($rental->bukti_foto), 404);

        return Storage::disk('local')->response($rental->bukti_foto);
    }

    /**
     * @return array{year: int, desa: string, status: string, search: string}
     */
    private function validatedFilters(Request $request): array
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'between:2000,2100'],
            'desa' => ['nullable', Rule::in(config('farmer.villages'))],
            'status' => [
                'nullable',
                Rule::in([
                    Rental::PAYMENT_PAID,
                    Rental::PAYMENT_UNPAID,
                    Rental::PAYMENT_FAILED,
                    Rental::PAYMENT_EXPIRED,
                ]),
            ],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        return [
            'year' => (int) ($filters['year'] ?? now()->year),
            'desa' => $filters['desa'] ?? '',
            'status' => $filters['status'] ?? '',
            'search' => trim($filters['search'] ?? ''),
        ];
    }

    /**
     * @param  array{year: int, desa: string, status: string, search: string}  $filters
     * @return Builder<Rental>
     */
    private function filteredRentals(array $filters): Builder
    {
        $numericSearch = preg_match('/^(?:SWH-)?0*(\d+)$/i', $filters['search'], $matches) === 1
            ? (int) $matches[1]
            : null;

        return Rental::query()
            ->whereBetween('tanggal_panen', [sprintf('%d-01-01', $filters['year']), sprintf('%d-12-31', $filters['year'])])
            ->when($filters['desa'] !== '', fn (Builder $query) => $query->where('desa', $filters['desa']))
            ->when($filters['status'] !== '', fn (Builder $query) => $query->where('status_pembayaran', $filters['status']))
            ->when($filters['search'] !== '', function (Builder $query) use ($numericSearch, $filters): void {
                $query->where(function (Builder $query) use ($numericSearch, $filters): void {
                    $query->where('desa', 'like', '%'.$filters['search'].'%')
                        ->orWhereHas('farmer', fn (Builder $farmerQuery) => $farmerQuery
                            ->where('nama_lengkap', 'like', '%'.$filters['search'].'%')
                            ->orWhere('desa', 'like', '%'.$filters['search'].'%'));

                    if ($numericSearch !== null) {
                        $query->orWhere('id', $numericSearch);
                    }
                });
            });
    }

    private function paymentStatusLabel(string $status): string
    {
        return match ($status) {
            Rental::PAYMENT_PAID => 'Lunas',
            Rental::PAYMENT_UNPAID => 'Menunggu pembayaran',
            Rental::PAYMENT_FAILED => 'Gagal',
            Rental::PAYMENT_EXPIRED => 'Kedaluwarsa',
            default => $status,
        };
    }

    private function escapeCsvCell(string $value): string
    {
        return preg_match('/^[\s=+\-@＝＋－＠]/u', $value) === 1 ? "'".$value : $value;
    }
}
