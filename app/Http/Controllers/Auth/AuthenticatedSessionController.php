<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    // Menampilkan halaman login dan menyiapkan akun demo pada lingkungan lokal.
    public function create(): Response
    {
        $demoCredentials = app()->environment('local') ? config('auth.demo') : null;

        if ($demoCredentials) {
            $demoUser = User::firstOrNew(['email' => $demoCredentials['email']]);

            if (! $demoUser->exists || ! Hash::check($demoCredentials['password'], $demoUser->password)) {
                $demoUser->forceFill([
                    'name' => 'RuangKata Demo',
                    'password' => Hash::make($demoCredentials['password']),
                ])->save();
            }
        }

        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'canRegister' => Route::has('register'),
            'demoCredentials' => $demoCredentials,
            'status' => session('status'),
        ]);
    }

    // Memvalidasi login, memperbarui sesi, lalu mengarahkan ke halaman tujuan.
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    // Mengeluarkan pengguna dan membersihkan seluruh data sesi login.
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
