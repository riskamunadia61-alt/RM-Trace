<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    private const ROLES = [
        'admin',
        'logistics_operator',
        'customer',
    ];

    /**
     * Menampilkan daftar pengguna.
     */
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->role);
            })
            ->when(in_array($request->status, ['active', 'inactive'], true), function ($query) use ($request) {
                $query->where('is_active', $request->status === 'active');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statistics = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
            'admins' => User::where('role', 'admin')->count(),
            'operators' => User::where('role', 'logistics_operator')->count(),
            'customers' => User::where('role', 'customer')->count(),
        ];

        return view('admin.users.index', compact('users', 'statistics'));
    }

    /**
     * Menampilkan form tambah pengguna.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(self::ROLES)],
            'password' => ['required', 'confirmed', Password::min(8)],
            'is_active' => ['required', 'boolean'],
        ]);

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pengguna.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(self::ROLES)],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $isActive = (bool) $validated['is_active'];
        $newRole = $validated['role'];

        // Administrator tidak boleh menonaktifkan akunnya sendiri.
        if ($user->id === Auth::id() && !$isActive) {
            return back()
                ->withInput()
                ->withErrors([
                    'is_active' => 'Anda tidak dapat menonaktifkan akun sendiri.',
                ]);
        }

        // Administrator tidak boleh mengubah role akunnya sendiri.
        if ($user->id === Auth::id() && $newRole !== 'admin') {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Anda tidak dapat mengubah role akun sendiri.',
                ]);
        }

        // Lindungi administrator aktif terakhir.
        $removingAdminAccess =
            $user->role === 'admin' &&
            $user->is_active &&
            (!$isActive || $newRole !== 'admin');

        if ($removingAdminAccess) {
            $otherActiveAdmins = User::where('role', 'admin')
                ->where('is_active', true)
                ->where('id', '!=', $user->id)
                ->count();

            if ($otherActiveAdmins === 0) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'role' => 'Administrator aktif terakhir tidak dapat dinonaktifkan atau diubah role-nya.',
                    ]);
            }
        }

        $passwordChanged = !empty($validated['password']);
        $roleChanged = $user->role !== $newRole;
        $accountDeactivated = $user->is_active && !$isActive;

        if (!$passwordChanged) {
            unset($validated['password']);
        }

        DB::transaction(function () use (
            $user,
            $validated,
            $passwordChanged,
            $roleChanged,
            $accountDeactivated
        ) {
            $user->update($validated);

            // Cabut seluruh token jika password, role, atau status akun berubah.
            if ($passwordChanged || $roleChanged || $accountDeactivated) {
                $user->tokens()->delete();
            }
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(User $user)
    {
        // Administrator tidak boleh menghapus akunnya sendiri.
        if ($user->id === Auth::id()) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun sendiri.'
            );
        }

        // Lindungi administrator aktif terakhir.
        if ($user->role === 'admin' && $user->is_active) {
            $otherActiveAdmins = User::where('role', 'admin')
                ->where('is_active', true)
                ->where('id', '!=', $user->id)
                ->count();

            if ($otherActiveAdmins === 0) {
                return back()->with(
                    'error',
                    'Administrator aktif terakhir tidak dapat dihapus.'
                );
            }
        }

        DB::transaction(function () use ($user) {
            // Hapus token API sebelum menghapus pengguna.
            $user->tokens()->delete();

            $user->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
