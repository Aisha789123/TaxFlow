<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    public function index(Request $request): View
    {
        return view('assessments.index', [
            'assessments' => $request->user()->assessments()->orderByDesc('due_date')->get(),
        ]);
    }

    public function show(Request $request, Assessment $assessment): View
    {
        abort_unless($assessment->user_id === $request->user()->id, 403);

        return view('assessments.show', [
            'assessment' => $assessment,
        ]);
    }
}
