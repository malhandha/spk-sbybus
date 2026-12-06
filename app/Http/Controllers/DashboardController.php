<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $roleName = $user->role?->name;

        return match ($roleName) {
            'Admin' => redirect()->route('superadmin.dashboard'),
            'User' => redirect()->route('dashboard.user'),
            'Manager' => redirect()->route('dashboard.manager'),
            'Kepala Cabang' => redirect()->route('dashboard.kepala-cabang'),
            default => abort(403, 'Role tidak memiliki akses dashboard.'),
        };
    }
}
