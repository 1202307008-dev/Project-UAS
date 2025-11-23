<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'totalUsers' => User::count(),
            'totalAbsensi' => Absensi::count(), // aman tanpa created_at
        ]);
    }
}
