<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        return view('profile.show', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'street' => ['nullable', 'string', 'max:255'],
            'house_number' => ['nullable', 'string', 'max:20'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'city' => ['nullable', 'string', 'max:255'],
            'iban' => ['nullable', 'string', 'max:34'],
            'annual_income' => ['nullable', 'numeric', 'min:0'],
            'number_of_children' => ['required', 'integer', 'min:0', 'max:20'],
            'has_partner' => ['sometimes', 'boolean'],
            'partner_name' => ['nullable', 'string', 'max:255', 'required_if:has_partner,1'],
            'partner_date_of_birth' => ['nullable', 'date'],
            'partner_income' => ['nullable', 'numeric', 'min:0'],
        ], [
            'number_of_children.required' => 'Vul het aantal kinderen in. Heeft u geen kinderen, vul dan 0 in.',
            'number_of_children.integer' => 'Het aantal kinderen moet een heel getal zijn.',
            'number_of_children.min' => 'Het aantal kinderen kan niet negatief zijn.',
            'number_of_children.max' => 'Het aantal kinderen mag maximaal 20 zijn.',
        ]);

        $data['has_partner'] = $request->boolean('has_partner');

        if (! $data['has_partner']) {
            $data['partner_name'] = null;
            $data['partner_date_of_birth'] = null;
            $data['partner_income'] = null;
        }

        $request->user()->update($data);

        return redirect()->route('profile.show')->with('status', 'Uw gegevens zijn bijgewerkt.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('profile.show')->with('status', 'Uw wachtwoord is gewijzigd.');
    }
}
