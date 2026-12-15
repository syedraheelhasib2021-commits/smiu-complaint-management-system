<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): View
    {
        return view('auth.register');
    }

    public function store(
        RegisterRequest $request
    ): RedirectResponse {

        $validated = $request->validated();

        $user = new User([
            'name' => $validated['name'],
            'student_id' => $validated['student_id'],
            'email' => $validated['email'],
            'department' => $validated['department'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
        ]);

        $user->role = 'student';

        $user->is_active = true;

        $user->save();

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('student.dashboard')
            ->with(
                'success',
                'Your student account has been created successfully.'
            );
    }
}