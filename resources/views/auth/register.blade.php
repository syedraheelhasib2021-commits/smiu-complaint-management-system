@extends('layouts.auth')

@section('title', 'Student Registration')

@section('content')

<div class="row justify-content-center">

    <div class="col-12 col-md-10 col-lg-8">

        <div class="auth-card">

            <div class="text-center mb-4">

                <span class="auth-icon mb-3">
                    <i class="bi bi-person-plus"></i>
                </span>

                <h1 class="h3 fw-bold">
                    Create Student Account
                </h1>

                <p class="portal-muted">
                    Register to submit and track your university complaints.
                </p>

            </div>

            <form method="POST"
                  action="{{ route('student.register.store') }}"
                  id="registrationForm">

                @csrf

                <div class="row g-3">

                    <div class="col-md-6">

                        <label for="name"
                               class="form-label">
                            Full Name *
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control
                                   @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            maxlength="255"
                            required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label for="student_id"
                               class="form-label">
                            Student ID *
                        </label>

                        <input
                            type="text"
                            name="student_id"
                            id="student_id"
                            class="form-control
                                   @error('student_id') is-invalid @enderror"
                            value="{{ old('student_id') }}"
                            placeholder="Enter your student ID"
                            maxlength="50"
                            required>

                        @error('student_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label for="email"
                               class="form-label">
                            Email Address *
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control
                                   @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            autocomplete="email"
                            maxlength="255"
                            required>

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label for="phone"
                               class="form-label">
                            Phone Number
                        </label>

                        <input
                            type="tel"
                            name="phone"
                            id="phone"
                            class="form-control
                                   @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}"
                            placeholder="Enter your phone number"
                            autocomplete="tel"
                            maxlength="25">

                        @error('phone')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-12">

                        <label for="department"
                               class="form-label">
                            Department *
                        </label>

                        <input
                            type="text"
                            name="department"
                            id="department"
                            class="form-control
                                   @error('department') is-invalid @enderror"
                            value="{{ old('department') }}"
                            placeholder="Enter your department"
                            maxlength="100"
                            required>

                        @error('department')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label for="password"
                               class="form-label">
                            Password *
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control
                                   @error('password') is-invalid @enderror"
                            autocomplete="new-password"
                            placeholder="Create a strong password"
                            minlength="8"
                            maxlength="72"
                            required>

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label for="password_confirmation"
                               class="form-label">
                            Confirm Password *
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control"
                            autocomplete="new-password"
                            placeholder="Re-enter your password"
                            minlength="8"
                            maxlength="72"
                            required>

                    </div>

                    <div class="col-12">

                        <div class="small portal-muted">
                            Password must contain at least 8 characters,
                            including uppercase and lowercase letters,
                            a number and a special character.
                        </div>

                    </div>

                    <div class="col-12 mt-4">

                        <button type="submit"
                                class="btn btn-portal w-100">

                            <i class="bi bi-person-check me-2"></i>
                            Create Account

                        </button>

                    </div>

                </div>

            </form>

            <hr class="my-4">

            <p class="text-center portal-muted small mb-0">

                Already have an account?

                <a href="{{ route('student.login') }}">
                    Sign In
                </a>

            </p>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>
    const password = document.getElementById('password');

    const confirmation =
        document.getElementById('password_confirmation');

    function validatePassword() {

        if (password.value !== confirmation.value) {

            confirmation.setCustomValidity(
                'The passwords do not match.'
            );

        } else {

            confirmation.setCustomValidity('');

        }
    }

    password.addEventListener('input', validatePassword);

    confirmation.addEventListener('input', validatePassword);
</script>

@endpush