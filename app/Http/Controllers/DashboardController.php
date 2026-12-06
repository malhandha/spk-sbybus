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

        // Batasi role yang boleh masuk dashboard
        if (!in_array($roleName, [
            'Admin',
            'User',
            'Manager',
            'Kepala Cabang',
        ])) {
            abort(403, 'Role tidak memiliki akses dashboard.');
        }

        return view('dashboard.index', compact(
            'user',
            'roleName'
        ));
    }
}
