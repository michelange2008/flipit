<?php

namespace App\Http\Controllers;

use App\Mail\SignInCode;
use App\Models\LoginCode;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']]);
        $email = mb_strtolower(trim($data['email']));
        $key = 'login-code:'.hash('sha256', $email);
        if (RateLimiter::tooManyAttempts($key, 1)) {
            return back()->withErrors(['email' => 'Patientez une minute avant de demander un nouveau code.'])->withInput();
        }
        RateLimiter::hit($key, 60);
        $request->session()->forget('local_code');
        $request->session()->put('login_email', $email);
        $user = User::where('email', $email)->first();
        if ($user) {
            $code = (string) random_int(100000, 999999);
            LoginCode::updateOrCreate(['user_id' => $user->id], [
                'code_hash' => Hash::make($code), 'attempts' => 0, 'expires_at' => now()->addMinutes(10),
            ]);
            try {
                Mail::to($user->email)->send(new SignInCode($code));
            } catch (\Throwable $exception) {
                report($exception);
                LoginCode::where('user_id', $user->id)->delete();

                return back()->withErrors(['email' => 'L’envoi est indisponible. Réessayez dans quelques instants.'])->withInput();
            }
            if (app()->environment('local') && config('flipit.local_code') && config('mail.default') === 'log') {
                $request->session()->put('local_code', $code);
            }
        }

        return redirect()->route('login.verify');
    }

    public function challenge(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('login_email')) {
            return redirect()->route('login');
        }

        return view('auth.verify');
    }

    public function verify(Request $request): RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'regex:/^[0-9]{6}$/']]);
        $user = User::where('email', $request->session()->get('login_email', ''))->first();
        $valid = $user && DB::transaction(function () use ($user, $data): bool {
            $record = LoginCode::where('user_id', $user->id)->lockForUpdate()->first();
            if (! $record || $record->expires_at->isPast() || $record->attempts >= 5) {
                return false;
            }
            $record->increment('attempts');
            if (! Hash::check($data['code'], $record->code_hash)) {
                return false;
            }
            $record->delete();

            return true;
        });
        if (! $valid) {
            return back()->withErrors(['code' => 'Code incorrect ou expiré. Demandez un nouveau code après cinq essais.']);
        }
        $user->forceFill(['email_verified_at' => now()])->save();
        Auth::login($user, true);
        $request->session()->regenerate();
        $request->session()->forget(['login_email', 'local_code']);

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
