<?php

namespace App\Http\Controllers;

use App\Services\ToeslagEligibilityService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ToeslagController extends Controller
{
    public function index(Request $request, ToeslagEligibilityService $eligibilityService): View
    {
        $user = $request->user();

        return view('toeslagen.index', [
            'catalog' => $this->catalog(),
            'eligibility' => $eligibilityService->evaluate($user),
            'activeApplications' => $user->toeslagApplications()
                ->whereIn('status', ['in_behandeling', 'goedgekeurd'])
                ->get()
                ->keyBy('type'),
        ]);
    }

    /**
     * @return array<string, array{name: string, description: string}>
     */
    private function catalog(): array
    {
        return [
            'huurtoeslag' => [
                'name' => 'Huurtoeslag',
                'description' => 'Een bijdrage in de huurkosten als u een huurwoning heeft en uw inkomen onder de grens valt.',
            ],
            'zorgtoeslag' => [
                'name' => 'Zorgtoeslag',
                'description' => 'Een bijdrage in de kosten van uw zorgverzekering.',
            ],
            'kinderopvangtoeslag' => [
                'name' => 'Kinderopvangtoeslag',
                'description' => 'Een bijdrage in de kosten van kinderopvang voor werkende ouders.',
            ],
        ];
    }
}
