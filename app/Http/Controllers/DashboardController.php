<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'taxReturns' => $user->taxReturns()->orderByDesc('year')->get(),
            'assessments' => $user->assessments()->orderByDesc('due_date')->get(),
            'unreadMessages' => $user->messages()->whereNull('read_at')->count(),
            'latestMessages' => $user->messages()->latest()->take(3)->get(),
        ]);
    }
}
