<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showStudentLogin(): View
    {
        return view('auth.student-login');
    }

    public function showAdminLogin(): View
    {
        return view('auth.admin-login');
    }

    public function studentLogin(
        LoginRequest $request
    ): RedirectResponse {
        return $this->authenticate(
            $request,
            'student'
        );
    }

    public function adminLogin(
        LoginRequest $request
    ): RedirectResponse {
        return $this->authenticate(
            $request,
            'admin'
        );
    }

    private function authenticate(
        LoginRequest $request,
        string $role
    ): RedirectResponse {

        $credentials = $request->validated();

        $key = 'login:'
            . Str::lower($credentials['email'])
            . '|'
            . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {

            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => "Too many login attempts. "
                    . "Please try again in {$seconds} seconds.",
            ]);
        }

        RateLimiter::hit($key, 60);

        $authenticated = Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => $role,
            'is_active' => true,
        ]);

        if (!$authenticated) {
            throw ValidationException::withMessages([
                'email' => 'Invalid login credentials or account unavailable.',
            ]);
        }

        RateLimiter::clear($key);

        $request->session()->regenerate();

        return redirect()
            ->route(
                $role === 'admin'
                    ? 'admin.dashboard'
                    : 'student.dashboard'
            )
            ->with(
                'success',
                'You have logged in successfully.'
            );
    }

    public function logout(
        Request $request
    ): RedirectResponse {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with(
                'success',
                'You have been logged out successfully.'
            );
    }
}