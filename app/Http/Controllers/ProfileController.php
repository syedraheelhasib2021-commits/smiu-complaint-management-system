<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(
        UpdateProfileRequest $request
    ): RedirectResponse {

        $user = $request->user();

        $validated = $request->validated();

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ]);

        if ($user->isStudent()) {

            $user->department =
                $validated['department'];
        }

        if ($user->isDirty('email')) {

            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with(
                'success',
                'Your profile has been updated successfully.'
            );
    }

    public function password(): View
    {
        return view('profile.password');
    }

    public function updatePassword(
        UpdatePasswordRequest $request
    ): RedirectResponse {

        $validated = $request->validated();

        $user = $request->user();

        $loginRoute = $user->isAdmin()
            ? 'admin.login'
            : 'student.login';

        DB::transaction(function () use (
            $user,
            $validated
        ) {

            $lockedUser = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            if (
                !Hash::check(
                    $validated['current_password'],
                    $lockedUser->password
                )
            ) {

                throw ValidationException::withMessages([
                    'current_password' =>
                        'Your current password is incorrect.',
                ]);
            }

            $lockedUser->password =
                $validated['password'];

            $lockedUser->remember_token = null;

            $lockedUser->save();

            if (config('session.driver') === 'database') {

                DB::connection(
                    config('session.connection')
                )
                    ->table(config('session.table', 'sessions'))
                    ->where('user_id', $lockedUser->id)
                    ->delete();
            }
        });

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route($loginRoute)
            ->with(
                'success',
                'Your password has been changed. Please sign in again.'
            );
    }
}