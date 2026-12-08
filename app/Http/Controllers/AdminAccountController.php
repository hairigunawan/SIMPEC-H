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
        $accounts = User::query()->whereIn('role', array_keys(self::MANAGED_ROLES));

        if ($group === 'staff') {
            $accounts->whereIn('role', [
                User::ROLE_SUPERVISOR,
                User::ROLE_OPERATOR,
                User::ROLE_HELPER,
            ]);
        } elseif ($group === 'farmers') {
            $accounts->where('role', User::ROLE_FARMER);
        }

        return view('admin.accounts.index', [
            'accounts' => $accounts
                ->orderBy('role')
                ->orderBy('nama_lengkap')
                ->paginate(20)
                ->withQueryString(),
            'group' => $group,
        ]);
    }

    public function create(): View
    {
        return view('admin.accounts.form', [
            'account' => new User,
            'roles' => self::MANAGED_ROLES,
            'villages' => config('farmer.villages'),
            'isEditing' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        User::query()->create([
            ...$this->accountData($validated),
            'is_active' => true,
        ]);

        return redirect()->route('admin.accounts.index')->with('status', 'Akun berhasil dibuat.');
    }

    public function edit(User $account): View
    {
        $this->ensureManagedAccount($account);

        return view('admin.accounts.form', [
            'account' => $account,
            'roles' => self::MANAGED_ROLES,
            'villages' => config('farmer.villages'),
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, User $account): RedirectResponse
    {
        $this->ensureManagedAccount($account);
        $validated = $request->validate($this->rules($account));
        $account->fill($this->accountData($validated));

        if (filled($validated['password'] ?? null)) {
            $account->password = $validated['password'];
        }

        $account->save();

        return redirect()->route('admin.accounts.index')->with('status', 'Perubahan akun berhasil disimpan.');
    }

    public function toggleStatus(User $account): RedirectResponse
    {
        $this->ensureManagedAccount($account);
        $account->is_active = ! $account->is_active;
        $account->save();

        return redirect()->route('admin.accounts.index')->with('status', 'Status akun berhasil diperbarui.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(?User $account = null): array
    {
        $emailRule = Rule::unique('users', 'email');
        $phoneRule = Rule::unique('users', 'no_hp');
        $nikRule = Rule::unique('users', 'nik');

        if ($account) {
            $emailRule->ignore($account);
            $phoneRule->ignore($account);
            $nikRule->ignore($account);
        }

        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(array_keys(self::MANAGED_ROLES))],
            'email' => [
                'nullable',
                'required_if:role,'.User::ROLE_SUPERVISOR.','.User::ROLE_OPERATOR.','.User::ROLE_HELPER,
                'email',
                'max:254',
                $emailRule,
            ],
            'no_hp' => ['required', 'string', 'max:15', $phoneRule],
            'nik' => [
                'nullable',
                'required_if:role,'.User::ROLE_FARMER,
                'digits:16',
                $nikRule,
            ],
            'desa' => [
                'nullable',
                'required_if:role,'.User::ROLE_FARMER,
                Rule::in(config('farmer.villages')),
            ],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'decimal:0,8', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'decimal:0,8', 'between:-180,180'],
            'password' => [$account ? 'nullable' : 'required', 'string', 'min:8'],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function accountData(array $validated): array
    {
        $isFarmer = $validated['role'] === User::ROLE_FARMER;

        return [
            'nama_lengkap' => $validated['nama_lengkap'],
            'role' => $validated['role'],
            'email' => $validated['email'] ?? null,
            'no_hp' => $validated['no_hp'],
            'nik' => $isFarmer ? $validated['nik'] : null,
            'desa' => $isFarmer ? $validated['desa'] : null,
            'latitude' => $isFarmer ? ($validated['latitude'] ?? null) : null,
            'longitude' => $isFarmer ? ($validated['longitude'] ?? null) : null,
            ...(! empty($validated['password']) ? ['password' => $validated['password']] : []),
        ];
    }

    private function ensureManagedAccount(User $account): void
    {
        abort_unless(in_array($account->role, array_keys(self::MANAGED_ROLES), true), 404);
    }
}
