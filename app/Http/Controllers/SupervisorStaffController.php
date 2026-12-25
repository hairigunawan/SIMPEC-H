<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupervisorStaffController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const MANAGEABLE_ROLES = [
        User::ROLE_OPERATOR,
        User::ROLE_HELPER,
    ];

    public function index(): View
    {
        return view('supervisor.staff.index', [
            'operators' => $this->staffQuery(User::ROLE_OPERATOR)->get(),
            'helpers' => $this->staffQuery(User::ROLE_HELPER)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        User::query()->create([
            ...$this->accountData($validated),
            'password' => $validated['password'],
            'aktif' => true,
        ]);

        return back()->with('status', 'Staf alat berhasil ditambahkan.');
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        $this->ensureManageable($staff);

        $validated = $request->validate($this->rules($staff));

        $staff->fill($this->accountData($validated));

        if (filled($validated['password'] ?? null)) {
            $staff->password = $validated['password'];
        }

        $staff->save();

        return back()->with('status', 'Data staf alat berhasil diperbarui.');
    }

    public function toggleStatus(User $staff): RedirectResponse
    {
        $this->ensureManageable($staff);

        $staff->aktif = ! $staff->aktif;
        $staff->save();

        return back()->with('status', 'Status staf alat berhasil diperbarui.');
    }

    private function staffQuery(string $peran): Builder
    {
        return User::query()
            ->where('peran', $peran)
            ->withCount(['operatedRentals', 'assistedRentals'])
            ->orderBy('nama_lengkap');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(?User $staff = null): array
    {
        $emailRule = Rule::unique('pengguna', 'email');
        $phoneRule = Rule::unique('pengguna', 'no_hp');

        if ($staff) {
            $emailRule->ignore($staff);
            $phoneRule->ignore($staff);
        }

        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'peran' => ['required', Rule::in(self::MANAGEABLE_ROLES)],
            'email' => ['required', 'email', 'max:254', $emailRule],
            'no_hp' => ['required', 'string', 'max:15', $phoneRule],
            'password' => [$staff ? 'nullable' : 'required', 'string', 'min:8', 'max:255'],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function accountData(array $validated): array
    {
        return [
            'nama_lengkap' => $validated['nama_lengkap'],
            'peran' => $validated['peran'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
        ];
    }

    private function ensureManageable(User $staff): void
    {
        abort_unless(in_array($staff->peran, self::MANAGEABLE_ROLES, true), 404);
    }
}
