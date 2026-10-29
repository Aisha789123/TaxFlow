<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'klantnummer' => $this->generateKlantnummer(),
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('profile.show')
            ->with('status', 'Welkom bij TaxFlow NL! Vul hieronder uw gegevens verder aan.');
    }

    private function generateKlantnummer(): string
    {
        do {
            $klantnummer = 'NL'.str_pad((string) random_int(0, 9999999999), 10, '0', STR_PAD_LEFT);
        } while (User::where('klantnummer', $klantnummer)->exists());

        return $klantnummer;
    }
}
