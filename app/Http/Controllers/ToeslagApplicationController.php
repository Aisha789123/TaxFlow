<?php

namespace App\Http\Controllers;

use App\Models\ToeslagApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ToeslagApplicationController extends Controller
{
    public function index(Request $request): View
    {
        return view('toeslag-aanvragen.index', [
            'applications' => $request->user()->toeslagApplications()->latest()->get(),
        ]);
    }

    public function create(Request $request, string $type): View
    {
        $this->assertValidType($type);

        $existing = $request->user()->toeslagApplications()
            ->where('type', $type)
            ->whereIn('status', ['in_behandeling', 'goedgekeurd'])
            ->first();

        return view('toeslag-aanvragen.create', [
            'type' => $type,
            'typeName' => ToeslagApplication::TYPES[$type],
            'existing' => $existing,
            'defaultChildren' => $request->user()->number_of_children,
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $this->assertValidType($type);

        $hasActive = $request->user()->toeslagApplications()
            ->where('type', $type)
            ->whereIn('status', ['in_behandeling', 'goedgekeurd'])
            ->exists();

        if ($hasActive) {
            return redirect()->route('toeslag-aanvragen.index')
                ->with('status', 'U heeft al een lopende of goedgekeurde aanvraag voor '.ToeslagApplication::TYPES[$type].'.');
        }

        $data = $request->validate(array_merge(
            ['toelichting' => ['nullable', 'string', 'max:1000']],
            $this->detailRules($type)
        ));

        $toelichting = $data['toelichting'] ?? null;
        unset($data['toelichting']);

        $request->user()->toeslagApplications()->create([
            'type' => $type,
            'status' => 'in_behandeling',
            'details' => $data,
            'toelichting' => $toelichting,
        ]);

        return redirect()->route('toeslag-aanvragen.index')
            ->with('status', 'Uw aanvraag voor '.ToeslagApplication::TYPES[$type].' is ingediend.');
    }

    public function edit(Request $request, ToeslagApplication $aanvraag): View
    {
        $this->authorizeEditable($request, $aanvraag);

        return view('toeslag-aanvragen.edit', [
            'aanvraag' => $aanvraag,
        ]);
    }

    public function update(Request $request, ToeslagApplication $aanvraag): RedirectResponse
    {
        $this->authorizeEditable($request, $aanvraag);

        $data = $request->validate(array_merge(
            ['toelichting' => ['nullable', 'string', 'max:1000']],
            $this->detailRules($aanvraag->type)
        ));

        $toelichting = $data['toelichting'] ?? null;
        unset($data['toelichting']);

        $aanvraag->update([
            'details' => $data,
            'toelichting' => $toelichting,
        ]);

        return redirect()->route('toeslag-aanvragen.index')->with('status', 'Uw aanvraag is bijgewerkt.');
    }

    public function cancel(Request $request, ToeslagApplication $aanvraag): RedirectResponse
    {
        $this->authorizeEditable($request, $aanvraag);

        $aanvraag->update(['status' => 'ingetrokken']);

        return redirect()->route('toeslag-aanvragen.index')->with('status', 'Uw aanvraag is ingetrokken.');
    }

    public function destroy(Request $request, ToeslagApplication $aanvraag): RedirectResponse
    {
        $this->authorizeEditable($request, $aanvraag);

        $aanvraag->delete();

        return redirect()->route('toeslag-aanvragen.index')->with('status', 'Uw aanvraag is verwijderd.');
    }

    private function assertValidType(string $type): void
    {
        abort_unless(array_key_exists($type, ToeslagApplication::TYPES), 404);
    }

    private function authorizeEditable(Request $request, ToeslagApplication $aanvraag): void
    {
        abort_unless($aanvraag->user_id === $request->user()->id, 403);
        abort_unless($aanvraag->isPending(), 403, 'Deze aanvraag is al in behandeling genomen en kan niet meer worden gewijzigd.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function detailRules(string $type): array
    {
        return match ($type) {
            'huurtoeslag' => [
                'huur_bedrag' => ['required', 'numeric', 'min:0'],
            ],
            'zorgtoeslag' => [
                'verzekeraar' => ['required', 'string', 'max:255'],
                'polisnummer' => ['nullable', 'string', 'max:100'],
            ],
            'kinderopvangtoeslag' => [
                'kinderen_in_opvang' => ['required', 'integer', 'min:1', 'max:20'],
                'opvang_kosten_per_maand' => ['required', 'numeric', 'min:0'],
            ],
            default => [],
        };
    }
}
