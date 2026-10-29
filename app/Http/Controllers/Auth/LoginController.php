<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 60;

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = $this->throttleKey($request);

        // Check the limit first, so a locked out visitor cannot keep guessing passwords.
        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            return back()
                ->withErrors(['email' => 'Te veel inlogpogingen. Probeer het over '.RateLimiter::availableIn($throttleKey).' seconden opnieuw.'])
                ->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            return back()
                ->withErrors(['email' => 'De inloggegevens komen niet overeen met onze administratie.'])
                ->onlyInput('email');
        }

        // A blocked account has the right password, but may not stay logged in.
        if (Auth::user()->isBlocked()) {
            Auth::guard('web')->logout();
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            return back()
                ->withErrors(['email' => 'Uw account is geblokkeerd. Neem contact op met de beheerder.'])
                ->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    // Count attempts per email address and IP address, so "Jan@Example.com " and "jan@example.com" share one counter.
    private function throttleKey(Request $request): string
    {
        $email = Str::transliterate(Str::lower(trim($request->string('email'))));

        return 'login|'.$email.'|'.$request->ip();
    }
}
