<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BeauticianProfile;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();

        $customers = User::where('role', 'customer')->count();

        $beauticians = User::where('role', 'beautician')->count();

        $admins = User::where('role', 'admin')->count();

        $activeUsers = User::where('is_active', true)->count();

        $inactiveUsers = User::where('is_active', false)->count();

        $totalProfiles = BeauticianProfile::count();

        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'customers',
            'beauticians',
            'admins',
            'activeUsers',
            'inactiveUsers',
            'totalProfiles',
            'recentUsers'
        ));
    }
}