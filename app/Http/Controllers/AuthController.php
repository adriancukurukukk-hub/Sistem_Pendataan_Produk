<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View
    {
        return view('auth.form', [
            'mode' => 'login',
            'isPopup' => $request->boolean('popup'),
        ]);
    }

    public function showRegister(Request $request): View
    {
        return view('auth.form', [
            'mode' => 'register',
            'isPopup' => $request->boolean('popup'),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $credentials['email'] = strtolower($credentials['email']);

        if (! Auth::attempt([...$credentials, 'is_active' => true], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $user = Auth::user();
        $adminEmail = strtolower((string) config('auth.admin.email'));

        if ($user !== null && strtolower($user->email) === $adminEmail && ! $user->isAdministrator()) {
            $user->forceFill(['role' => 'admin'])->save();
        }

        $request->session()->regenerate();

        if ($request->boolean('popup')) {
            return redirect()->route('auth.popup-complete');
        }

        return Auth::user()?->isAdministrator()
            ? redirect()->intended(route('pages.dashboard'))
            : redirect()->route('pages.dashboard');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $validated['email'] = strtolower($validated['email']);

        $isAdministrator = strtolower($validated['email']) === strtolower((string) config('auth.admin.email'))
            && $validated['password'] === (string) config('auth.admin.password');
        $user = User::create([
            ...$validated,
            'role' => $isAdministrator ? 'admin' : 'user',
        ]);
        Auth::login($user);
        $request->session()->regenerate();

        return $request->boolean('popup')
            ? redirect()->route('auth.popup-complete')
            : redirect()->route('pages.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pages.dashboard');
    }
}
