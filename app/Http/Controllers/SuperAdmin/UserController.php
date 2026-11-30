<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Operator;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['role', 'operator']);

        // Pencarian berdasarkan nama atau email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('superadmin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        $operators = Operator::all();

        return view('superadmin.users.create', compact(
            'roles',
            'operators'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role_id' => ['required', 'exists:roles,id'],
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
            ->with('success', 'Akun berhasil ditambahkan.');
    }
    
public function edit(User $user)
{
    $roles = Role::all();
    $operators = Operator::all();

    return view('superadmin.users.edit', compact(
        'user',
        'roles',
        'operators'
    ));
}

public function update(Request $request, User $user)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'max:255',
            'unique:users,email,' . $user->id,
        ],
        'role_id' => ['required', 'exists:roles,id'],
        'operator_id' => ['nullable', 'exists:operators,id'],
        'password' => ['nullable', 'string', 'min:8', 'confirmed'],
    ]);

    // Superadmin tidak boleh mengubah role akunnya sendiri.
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
        ->with('success', 'Akun berhasil diperbarui.');
}

public function toggleStatus(User $user)
{
    if ($user->id === Auth::id()) {
        return back()->with('error', 'Tidak dapat mengubah status akun sendiri.');
    }

    $newStatus = $user->status === 'active' ? 'inactive' : 'active';

    // Jangan menonaktifkan Superadmin aktif terakhir.
    if (
        $newStatus === 'inactive' &&
        $user->role?->name === 'Superadmin'
    ) {
        $activeSuperadmins = User::whereHas('role', function ($query) {
            $query->where('name', 'Superadmin');
        })->where('status', 'active')->count();

        if ($activeSuperadmins <= 1) {
            return back()->with(
                'error',
                'Tidak dapat menonaktifkan Superadmin aktif terakhir.'
            );
        }
    }

    $user->update([
        'status' => $newStatus,
    ]);

    return back()->with(
        'success',
        'Status akun berhasil diubah menjadi ' . $newStatus . '.'
    );
}

public function destroy(User $user)
{
    if ($user->id === Auth::id()) {
        return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
    }

    // Lindungi Superadmin terakhir.
    if ($user->role?->name === 'Superadmin') {
        $superadminCount = User::whereHas('role', function ($query) {
            $query->where('name', 'Superadmin');
        })->count();

        if ($superadminCount <= 1) {
            return back()->with(
                'error',
                'Superadmin terakhir tidak boleh dihapus.'
            );
        }
    }

    $user->delete();

    return redirect()
        ->route('superadmin.users.index')
        ->with('success', 'Akun berhasil dihapus.');
}


}           
