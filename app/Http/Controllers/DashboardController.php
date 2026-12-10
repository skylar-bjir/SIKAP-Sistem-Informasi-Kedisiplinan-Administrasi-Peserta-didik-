<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    // Mengarahkan pengguna ke dashboard sesuai role-nya
    public function redirectByRole()
    {
        return match (auth()->user()->role) {
            User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
            User::ROLE_COUNSELOR => redirect()->route('counselor.dashboard'),
            User::ROLE_STAFF => redirect()->route('staff.dashboard'),
            User::ROLE_OSIS => redirect()->route('osis.dashboard'),
            default => abort(403, 'Role pengguna tidak dikenali.'),
        };
    }

    public function admin()
    {
        return view('dashboard.placeholder', ['title' => 'Dashboard Admin']);
    }

    public function counselor()
    {
        return view('dashboard.placeholder', ['title' => 'Dashboard Guru BK']);
    }

    public function staff()
    {
        return view('dashboard.placeholder', ['title' => 'Dashboard Staf Sekolah']);
    }

    public function osis()
    {
        return view('dashboard.placeholder', ['title' => 'Dashboard OSIS Kedisiplinan']);
    }
}