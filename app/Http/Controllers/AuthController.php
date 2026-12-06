<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Kalau sudah login, langsung ke dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function detectRole(Request $request): JsonResponse
    {
        $email = trim((string) $request->input('email', ''));
        $password = (string) $request->input('password', '');

        if ($email === '' || $password === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['matched' => false, 'role' => null, 'label' => null]);
        }

        if (! $this->isAllowedEmailDomain($email)) {
            return response()->json(['matched' => false, 'role' => null, 'label' => null]);
        }

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [Str::lower($email)])
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return response()->json(['matched' => false, 'role' => null, 'label' => null]);
        }

        return response()->json([
            'matched' => true,
            'role' => $user->role,
            'label' => User::ROLE_LABELS[$user->role] ?? $user->role,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => 'required|email:rfc,dns',
            'password' => 'required',
            'role' => ['nullable', Rule::in(User::ROLES)],
        ], [
            'role.in' => 'Role yang dipilih tidak valid.',
        ]);

        if (! $this->isAllowedEmailDomain($data['email'])) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Gunakan alamat email dengan domain yang valid dan terdaftar.',
                ]);
        }

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [Str::lower($data['email'])])
            ->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ]);
        }

        if ($request->filled('role') && $data['role'] !== $user->role) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'role' => 'Role yang dipilih tidak sesuai dengan data akun di database.',
                ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Simpan role resmi dari database (untuk Tester menjadi mode awal)
        session(['login_role' => $user->role]);

        return redirect()->route('dashboard');
    }

    public function switchRole(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isTester(), 403, 'Fitur ini hanya tersedia untuk role Tester.');

        $data = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        session(['login_role' => $data['role']]);

        return back();
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dashboard');
    }

    private function isAllowedEmailDomain(string $email): bool
    {
        $emailDomain = Str::lower(Str::afterLast($email, '@'));
        $blockedDomains = config('auth.login.blocked_email_domains', []);
        $allowedDomains = config('auth.login.allowed_email_domains', []);

        $isBlockedDomain = collect($blockedDomains)->contains(
            fn (string $domain): bool => $emailDomain === $domain || Str::endsWith($emailDomain, '.'.$domain)
        );
        $hasAllowedDomainList = $allowedDomains !== [];
        $isAllowedDomain = collect($allowedDomains)->contains(
            fn (string $domain): bool => $emailDomain === Str::lower($domain)
        );

        return ! $isBlockedDomain && (! $hasAllowedDomainList || $isAllowedDomain);
    }
}
