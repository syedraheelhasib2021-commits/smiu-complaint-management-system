@extends('layouts.dashboard')

@section('title', 'Change Password')

@section('content')

<div class="mb-4">

    <span class="eyebrow">Account Security</span>

    <h1 class="h2 mb-2">
        Change Password
    </h1>

    <p class="portal-muted mb-0">
        Update your password to protect your account.
    </p>

</div>

<div class="row g-4">

    <div class="col-xl-8">

        <div class="portal-card">

            <div class="d-flex align-items-center gap-3 mb-4">

                <span class="feature-icon icon-purple">

                    <i class="bi bi-shield-lock"></i>

                </span>

                <div>

                    <h2 class="h5 mb-1">
                        Update Your Password
                    </h2>

                    <p class="portal-muted small mb-0">

                        You will be asked to sign in again
                        after changing your password.

                    </p>

                </div>

            </div>

            <form method="POST"
                  action="{{ route('profile.password.update') }}">

                @csrf

                @method('PATCH')

                <div class="mb-4">

                    <label for="current_password"
                           class="form-label">

                        Current Password *

                    </label>

                    <input
                        type="password"
                        name="current_password"
                        id="current_password"
                        class="form-control @error('current_password') is-invalid @enderror"
                        placeholder="Enter your current password"
                        autocomplete="current-password"
                        required>

                    @error('current_password')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                </div>

                <div class="mb-4">

                    <label for="password" class="form-label">
                        New Password *
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Create a new password"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        required>

                    @error('password')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                </div>

                <div class="mb-4">

                    <label for="password_confirmation"
                           class="form-label">

                        Confirm New Password *

                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                        autocomplete="new-password"
                        placeholder="Re-enter your new password"
                        minlength="8"
                        maxlength="72"
                        required>

                </div>

                <div class="alert alert-warning">

                    <i class="bi bi-exclamation-triangle me-2"></i>

                    Changing your password will end your
                    current authenticated session.

                </div>

                <div class="d-flex flex-wrap gap-2">

                    <button type="submit"
                            class="btn btn-portal">

                        <i class="bi bi-key me-2"></i>

                        Update Password

                    </button>

                    <a href="{{ route('profile.edit') }}"
                       class="btn btn-portal-outline">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

    <div class="col-xl-4">

        <div class="portal-card">

            <span class="feature-icon icon-green mb-3">

                <i class="bi bi-shield-check"></i>

            </span>

            <h2 class="h5">
                Password Requirements
            </h2>

            @foreach([
                'At least 8 characters',
                'Uppercase and lowercase letters',
                'At least one number',
                'At least one special character',
                'Different from your current password'
            ] as $requirement)

                <div class="d-flex align-items-start gap-2 mb-3">

                    <i class="bi bi-check-circle text-success"></i>

                    <span class="small portal-muted">

                        {{ $requirement }}

                    </span>

                </div>

            @endforeach

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>
    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const password = document.getElementById(
                'password'
            );

            const confirmation = document.getElementById(
                'password_confirmation'
            );

            function validateConfirmation() {

                confirmation.setCustomValidity(
                    password.value === confirmation.value
                        ? ''
                        : 'The new passwords do not match.'
                );
            }

            password.addEventListener(
                'input',
                validateConfirmation
            );

            confirmation.addEventListener(
                'input',
                validateConfirmation
            );
        }
    );
</script>

@endpush