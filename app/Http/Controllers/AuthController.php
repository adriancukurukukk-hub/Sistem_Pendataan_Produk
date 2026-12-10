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
    public function showLogin(): View
    {
        return view('auth.form', [
            'mode' => 'login',
        ]);
    }

    public function showRegister(): View
    {
        return view('auth.form', [
            'mode' => 'register',
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $this->normalizeEmail($request);

        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], $this->messages());

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $user = Auth::user();
        if ($user !== null && ! $user->isAdministrator() && $this->isConfiguredAdmin($user->email, $credentials['password'])) {
            $user->forceFill(['role' => 'admin'])->save();
        }

        $request->session()->regenerate();

        $intended = (string) $request->session()->pull('url.intended');
        $mayOpenIntended = $intended !== ''
            && (Auth::user()->isAdministrator() || parse_url($intended, PHP_URL_PATH) === parse_url(route('pages.finance'), PHP_URL_PATH));

        return $mayOpenIntended
            ? redirect()->to($intended)
            : redirect()->route('pages.dashboard');
    }

    public function register(Request $request): RedirectResponse
    {
        $this->normalizeEmail($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], $this->messages());

        $isAdministrator = $this->isConfiguredAdmin($validated['email'], $validated['password']);

        // Email admin hanya boleh didaftarkan oleh pemilik kata sandi admin.
        if (! $isAdministrator && $validated['email'] === strtolower((string) config('auth.admin.email'))) {
            throw ValidationException::withMessages(['email' => 'Email ini tidak dapat didaftarkan.']);
        }

        $user = User::create([
            ...$validated,
            'role' => $isAdministrator ? 'admin' : 'user',
        ]);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pages.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pages.dashboard');
    }

    private function normalizeEmail(Request $request): void
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => strtolower(trim($request->input('email')))]);
        }
    }

    private function isConfiguredAdmin(string $email, string $password): bool
    {
        $adminPassword = (string) config('auth.admin.password');

        return $adminPassword !== ''
            && strtolower($email) === strtolower((string) config('auth.admin.email'))
            && hash_equals($adminPassword, $password);
    }

    /** @return array<string, string> */
    private function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah terdaftar. Silakan masuk.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Ulangi kata sandi tidak sama.',
        ];
    }
}
