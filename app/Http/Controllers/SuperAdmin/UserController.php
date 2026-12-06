<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Operator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Daftar pengguna.
     */
    public function index(Request $request)
    {
        $query = User::with(['role', 'operator']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $roles = Role::orderBy('name')->get();

        return view('superadmin.users.index', compact(
            'users',
            'roles'
        ));
    }

    /**
     * Form tambah pengguna.
     */
    public function create()
    {
        $roles = Role::whereIn('name', [
            'Admin',
            'User',
            'Manager',
            'Kepala Cabang',
        ])->orderBy('name')->get();

        $operators = Operator::orderBy('operator_name')->get();

        return view('superadmin.users.create', compact(
            'roles',
            'operators'
        ));
    }

    /**
     * Simpan pengguna baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role_id' => [
                'required',
                Rule::exists('roles', 'id')->whereIn('name', [
                    'Admin',
                    'User',
                    'Manager',
                    'Kepala Cabang',
                ]),
            ],
            'operator_id' => ['nullable', 'exists:operators,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'operator_id' => $validated['operator_id'] ?? null,
            'password' => $validated['password'],
            'status' => 'active',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()
            ->route('superadmin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Form edit pengguna.
     */
    public function edit(User $user)
    {
        $roles = Role::whereIn('name', [
            'Admin',
            'User',
            'Manager',
            'Kepala Cabang',
        ])->orderBy('name')->get();

        $operators = Operator::orderBy('operator_name')->get();

        return view('superadmin.users.edit', compact(
            'user',
            'roles',
            'operators'
        ));
    }

    /**
     * Perbarui pengguna.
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
            'role_id' => [
                'required',
                Rule::exists('roles', 'id')->whereIn('name', [
                    'Admin',
                    'User',
                    'Manager',
                    'Kepala Cabang',
                ]),
            ],
            'operator_id' => ['nullable', 'exists:operators,id'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Pengguna tidak boleh mengubah role akunnya sendiri.
        if ($user->id === Auth::id()) {
            $validated['role_id'] = $user->role_id;
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'operator_id' => $validated['operator_id'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        return redirect()
            ->route('superadmin.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Aktif/nonaktif pengguna.
     */
    public function toggleStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with(
                'error',
                'Tidak dapat mengubah status akun sendiri.'
            );
        }

        $newStatus = $user->status === 'active'
            ? 'inactive'
            : 'active';

        // Jangan menonaktifkan Admin aktif terakhir.
        if (
            $newStatus === 'inactive' &&
            $user->role?->name === 'Admin'
        ) {
            $activeAdmins = User::whereHas('role', function ($query) {
                $query->where('name', 'Admin');
            })->where('status', 'active')->count();

            if ($activeAdmins <= 1) {
                return back()->with(
                    'error',
                    'Admin aktif terakhir tidak dapat dinonaktifkan.'
                );
            }
        }

        $user->update(['status' => $newStatus]);

        return back()->with(
            'success',
            'Status pengguna berhasil diubah menjadi ' . $newStatus . '.'
        );
    }

    /**
     * Hapus pengguna.
     */
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with(
                'error',
                'Tidak dapat menghapus akun sendiri.'
            );
        }

        // Lindungi Admin terakhir.
        if ($user->role?->name === 'Admin') {
            $adminCount = User::whereHas('role', function ($query) {
                $query->where('name', 'Admin');
            })->count();

            if ($adminCount <= 1) {
                return back()->with(
                    'error',
                    'Admin terakhir tidak boleh dihapus.'
                );
            }
        }

        $user->delete();

        return redirect()
            ->route('superadmin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
<<<<<<< HEAD

    $user->delete();

    return redirect()
        ->route('superadmin.users.index')
        ->with('success', 'Akun berhasil dihapus.');
}


}           
=======
}
>>>>>>> yudha
