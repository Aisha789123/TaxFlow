<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ToeslagApplication;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'userCount' => User::where('role', 'user')->count(),
            'adminCount' => User::where('role', 'admin')->count(),
            'pendingApplications' => ToeslagApplication::where('status', 'in_behandeling')->count(),
        ]);
    }
}
