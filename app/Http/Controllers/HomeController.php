<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
{
    $user = Auth::user();

    if ($user->role == 'admin') {
        return redirect()->route('admin.dashboard');
    }

    elseif ($user->role == 'beautician') {
        return redirect()->route('beautician.dashboard');
    }

    else {
        return redirect()->route('customer.dashboard');
    }
}
}