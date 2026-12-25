<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminAccountController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const MANAGED_ROLES = [
        User::ROLE_SUPERVISOR => 'Pengawas',
        User::ROLE_OPERATOR => 'Operator',
        User::ROLE_HELPER => 'Pembantu operator',
        User::ROLE_FARMER => 'Petani',
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'group' => ['nullable', Rule::in(['staff', 'farmers'])],
        ]);
        $group = $filters['group'] ?? '';
        $accounts = User::query()->whereIn('peran', array_keys(self::MANAGED_ROLES));

        if ($group === 'staff') {
            $accounts->whereIn('peran', [
                User::ROLE_SUPERVISOR,
                User::ROLE_OPERATOR,
                User::ROLE_HELPER,
            ]);
        } elseif ($group === 'farmers') {
            $accounts->where('peran', User::ROLE_FARMER);
        }

        return view('admin.accounts.index', [
            'accounts' => $accounts
                ->orderBy('peran')
                ->orderBy('nama_lengkap')
                ->paginate(20)
                ->withQueryString(),
            'group' => $group,
        ]);
    }

    public function create(): View
    {
        $accountMode = request()->query('group') === 'farmers' ? 'farmer' : 'staff';
        $roles = $accountMode === 'farmer'
            ? [User::ROLE_FARMER => 'Petani']
            : [
                User::ROLE_SUPERVISOR => 'Pengawas',
                User::ROLE_OPERATOR => 'Operator',
                User::ROLE_HELPER => 'Pembantu operator',
            ];

        return view('admin.accounts.form', [
            'account' => new User,
            'roles' => $roles,
            'villages' => config('farmer.villages'),
            'isEditing' => false,
            'accountMode' => $accountMode,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $accountMode = $request->input('account_mode');

        if ($accountMode === 'farmer') {
            $request->merge(['peran' => User::ROLE_FARMER]);
            $allowedRoles = [User::ROLE_FARMER];
        } elseif ($accountMode === 'staff') {
            $allowedRoles = [
                User::ROLE_SUPERVISOR,
                User::ROLE_OPERATOR,
                User::ROLE_HELPER,
            ];
        } else {
            $allowedRoles = array_keys(self::MANAGED_ROLES);
        }

        $validated = $request->validate($this->rules(null, $allowedRoles));

        User::query()->create([
            ...$this->accountData($validated),
            'aktif' => true,
        ]);

        $group = $validated['peran'] === User::ROLE_FARMER ? 'farmers' : 'staff';

        return redirect()->route('admin.accounts.index', ['group' => $group])
            ->with('status', 'Akun berhasil dibuat.');
    }

    public function edit(User $account): View
    {
        $this->ensureManagedAccount($account);
        $accountMode = $account->peran === User::ROLE_FARMER ? 'farmer' : 'staff';
        $roles = $accountMode === 'farmer'
            ? [User::ROLE_FARMER => 'Petani']
            : [
                User::ROLE_SUPERVISOR => 'Pengawas',
                User::ROLE_OPERATOR => 'Operator',
                User::ROLE_HELPER => 'Pembantu operator',
            ];

        return view('admin.accounts.form', [
            'account' => $account,
            'roles' => $roles,
            'villages' => config('farmer.villages'),
            'isEditing' => true,
            'accountMode' => $accountMode,
        ]);
    }

    public function update(Request $request, User $account): RedirectResponse
    {
        $this->ensureManagedAccount($account);

        if ($account->peran === User::ROLE_FARMER) {
            $request->merge(['peran' => User::ROLE_FARMER]);
            $allowedRoles = [User::ROLE_FARMER];
        } else {
            $allowedRoles = [
                User::ROLE_SUPERVISOR,
                User::ROLE_OPERATOR,
                User::ROLE_HELPER,
            ];
        }

        $validated = $request->validate($this->rules($account, $allowedRoles));
        $account->fill($this->accountData($validated));

        if (filled($validated['password'] ?? null)) {
            $account->password = $validated['password'];
        }

        $account->save();

        $group = $account->peran === User::ROLE_FARMER ? 'farmers' : 'staff';

        return redirect()->route('admin.accounts.index', ['group' => $group])
            ->with('status', 'Perubahan akun berhasil disimpan.');
    }

    public function toggleStatus(User $account): RedirectResponse
    {
        $this->ensureManagedAccount($account);
        $account->aktif = ! $account->aktif;
        $account->save();

        $group = $account->peran === User::ROLE_FARMER ? 'farmers' : 'staff';

        return redirect()->route('admin.accounts.index', ['group' => $group])
            ->with('status', 'Status akun berhasil diperbarui.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(?User $account = null, ?array $allowedRoles = null): array
    {
        $emailRule = Rule::unique('pengguna', 'email');
        $phoneRule = Rule::unique('pengguna', 'no_hp');
        $nikRule = Rule::unique('pengguna', 'nik');

        if ($account) {
            $emailRule->ignore($account);
            $phoneRule->ignore($account);
            $nikRule->ignore($account);
        }

        $roleValues = $allowedRoles ?? array_keys(self::MANAGED_ROLES);

        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'peran' => ['required', Rule::in($roleValues)],
            'email' => [
                'nullable',
                'required_if:peran,'.User::ROLE_SUPERVISOR.','.User::ROLE_OPERATOR.','.User::ROLE_HELPER,
                'email',
                'max:254',
                $emailRule,
            ],
            'no_hp' => ['required', 'string', 'max:15', $phoneRule],
            'nik' => [
                'nullable',
                'required_if:peran,'.User::ROLE_FARMER,
                'digits:16',
                $nikRule,
            ],
            'desa' => [
                'nullable',
                'required_if:peran,'.User::ROLE_FARMER,
                Rule::in(config('farmer.villages')),
            ],
            'alamat' => ['nullable', 'string', 'max:255'],
            'lintang' => ['nullable', 'required_with:bujur', 'numeric', 'decimal:0,8', 'between:-90,90'],
            'bujur' => ['nullable', 'required_with:lintang', 'numeric', 'decimal:0,8', 'between:-180,180'],
            'password' => [$account ? 'nullable' : 'required', 'string', 'min:8'],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function accountData(array $validated): array
    {
        $isFarmer = $validated['peran'] === User::ROLE_FARMER;
        $coordinates = $isFarmer ? $this->villageCoordinates($validated['desa'] ?? null) : null;

        return [
            'nama_lengkap' => $validated['nama_lengkap'],
            'peran' => $validated['peran'],
            'email' => $validated['email'] ?? null,
            'no_hp' => $validated['no_hp'],
            'nik' => $isFarmer ? $validated['nik'] : null,
            'desa' => $isFarmer ? $validated['desa'] : null,
            'alamat' => $isFarmer ? ($validated['alamat'] ?? null) : null,
            'lintang' => $isFarmer ? ($validated['lintang'] ?? $coordinates['lintang'] ?? null) : null,
            'bujur' => $isFarmer ? ($validated['bujur'] ?? $coordinates['bujur'] ?? null) : null,
            ...(! empty($validated['password']) ? ['password' => $validated['password']] : []),
        ];
    }

    /**
     * @return array{lintang: string, bujur: string}|null
     */
    private function villageCoordinates(?string $desa): ?array
    {
        if ($desa === null || $desa === '') {
            return null;
        }

        $coordinates = config('farmer.village_coordinates.'.$desa);

        return is_array($coordinates) ? $coordinates : null;
    }

    private function ensureManagedAccount(User $account): void
    {
        abort_unless(in_array($account->peran, array_keys(self::MANAGED_ROLES), true), 404);
    }
}
