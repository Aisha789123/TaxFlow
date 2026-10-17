<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ToeslagApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ToeslagApplicationController extends Controller
{
    public function index(): View
    {
        return view('admin.toeslag-aanvragen.index', [
            // Applications that still need a decision come first, newest first within each group.
            'applications' => ToeslagApplication::with('user')
                ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', ['in_behandeling'])
                ->latest()
                ->paginate(15),
        ]);
    }

    public function approve(Request $request, ToeslagApplication $aanvraag): RedirectResponse
    {
        if ($error = $this->cannotReview($request, $aanvraag)) {
            return redirect()->route('admin.applications.index')->with('error', $error);
        }

        $data = $request->validate([
            'admin_notitie' => ['nullable', 'string', 'max:1000'],
        ], $this->noteMessages());

        $aanvraag->approve($data['admin_notitie'] ?? null);

        return redirect()->route('admin.applications.index')
            ->with('status', "De aanvraag voor {$aanvraag->typeLabel()} van {$aanvraag->user->name} is goedgekeurd.");
    }

    public function reject(Request $request, ToeslagApplication $aanvraag): RedirectResponse
    {
        if ($error = $this->cannotReview($request, $aanvraag)) {
            return redirect()->route('admin.applications.index')->with('error', $error);
        }

        $data = $request->validate([
            'admin_notitie' => ['required', 'string', 'max:1000'],
        ], $this->noteMessages());

        $aanvraag->reject($data['admin_notitie']);

        return redirect()->route('admin.applications.index')
            ->with('status', "De aanvraag voor {$aanvraag->typeLabel()} van {$aanvraag->user->name} is afgewezen.");
    }

    /**
     * Dutch validation messages for the admin note, shared by approve and reject.
     *
     * @return array<string, string>
     */
    private function noteMessages(): array
    {
        return [
            'admin_notitie.required' => 'Geef een toelichting waarom de aanvraag wordt afgewezen.',
            'admin_notitie.string' => 'De toelichting moet tekst zijn.',
            'admin_notitie.max' => 'De toelichting mag maximaal 1000 tekens bevatten.',
        ];
    }

    /**
     * Admins may only review pending applications of other users.
     * Returns an error message, or null when the review is allowed.
     */
    private function cannotReview(Request $request, ToeslagApplication $aanvraag): ?string
    {
        if ($aanvraag->user_id === $request->user()->id) {
            return 'U kunt uw eigen aanvraag niet beoordelen.';
        }

        if (! $aanvraag->isPending()) {
            return 'Deze aanvraag is al afgehandeld en kan niet meer worden beoordeeld.';
        }

        return null;
    }
}
