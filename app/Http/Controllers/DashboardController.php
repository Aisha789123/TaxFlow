<?php

namespace App\Http\Controllers;

use App\Services\ToeslagEligibilityService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, ToeslagEligibilityService $eligibilityService): View
    {
        $user = $request->user();

        $eligibleToeslagenCount = collect($eligibilityService->evaluate($user))
            ->whereIn('status', ['in_aanmerking', 'mogelijk_in_aanmerking'])
            ->count();

        return view('dashboard', [
            'taxReturns' => $user->taxReturns()->orderByDesc('year')->get(),
            'assessments' => $user->assessments()->orderByDesc('due_date')->get(),
            'unreadMessages' => $user->messages()->whereNull('read_at')->count(),
            'latestMessages' => $user->messages()->latest()->take(3)->get(),
            'eligibleToeslagenCount' => $eligibleToeslagenCount,
        ]);
    }
}
