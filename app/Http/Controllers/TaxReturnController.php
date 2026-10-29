<?php

namespace App\Http\Controllers;

use App\Models\TaxReturn;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaxReturnController extends Controller
{
    public function index(Request $request): View
    {
        return view('tax-returns.index', [
            'taxReturns' => $request->user()->taxReturns()->orderByDesc('year')->get(),
        ]);
    }

    public function show(Request $request, TaxReturn $taxReturn): View
    {
        abort_unless($taxReturn->user_id === $request->user()->id, 403);

        return view('tax-returns.show', [
            'taxReturn' => $taxReturn,
        ]);
    }
}
