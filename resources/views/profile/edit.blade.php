@extends('layouts.dashboard')

@section('title', 'Profile Settings')

@section('content')

<div class="mb-4">

    <span class="eyebrow">Account Management</span>

    <h1 class="h2 mb-2">
        Profile Settings
    </h1>

    <p class="portal-muted mb-0">
        Manage your personal information and account details.
    </p>

</div>

<div class="row g-4">

    <div class="col-xl-4">

        <div class="portal-card text-center">

            <div class="account-avatar mx-auto mb-3"
                 style="width: 90px; height: 90px; font-size: 38px;">

                {{ mb_strtoupper(
                    mb_substr($user->name, 0, 1)
                ) }}

            </div>

            <h2 class="h4 text-break">
                {{ $user->name }}
            </h2>

            <p class="portal-muted text-break">

                {{ $user->email }}

            </p>

            <span class="badge status-in_progress">

                {{ ucfirst($user->role) }} Account

            </span>

            <hr class="my-4">

            <div class="d-flex justify-content-between mb-3">

                <span class="portal-muted">
                    Account Status
                </span>

                <span class="badge status-resolved">
                    Active
                </span>

            </div>

            @if($user->isStudent())

                <div class="d-flex justify-content-between
                            gap-2 mb-3">

                    <span class="portal-muted">
                        Student ID
                    </span>

                    <strong class="text-break">
                        {{ $user->student_id }}
                    </strong>

                </div>

            @endif

            <div class="d-flex justify-content-between gap-2">

                <span class="portal-muted">
                    Member Since
                </span>

                <strong>

                    {{ $user->created_at->format('M Y') }}

                </strong>

            </div>

            <a href="{{ route('profile.password') }}"
               class="btn btn-portal-outline w-100 mt-4">

                <i class="bi bi-key me-2"></i>
                Change Password

            </a>

        </div>

    </div>

    <div class="col-xl-8">

        <div class="portal-card">

            <h2 class="h5 mb-4">

                <i class="bi bi-person-gear text-accent me-2"></i>

                Personal Information

            </h2>

            <form method="POST"
                  action="{{ route('profile.update') }}">

                @csrf

                @method('PATCH')

                <div class="row g-4">

                    <div class="col-md-6">

                        <label for="name" class="form-label">
                            Full Name *
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}"
                            maxlength="255"
                            autocomplete="name"
                            required>

                        @error('name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label for="email" class="form-label">
                            Email Address *
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}"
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

                        <label for="phone" class="form-label">
                            Phone Number
                        </label>

                        <input
                            type="tel"
                            name="phone"
                            id="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $user->phone) }}"
                            maxlength="25"
                            autocomplete="tel"
                            placeholder="Enter phone number">

                        @error('phone')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    @if($user->isStudent())

                        <div class="col-md-6">

                            <label for="student_id"
                                   class="form-label">

                                Student ID

                            </label>

                            <input
                                type="text"
                                id="student_id"
                                class="form-control"
                                value="{{ $user->student_id }}"
                                disabled>

                            <div class="form-text">

                                Your registered student ID
                                cannot be changed here.

                            </div>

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
                                class="form-control @error('department') is-invalid @enderror"
                                value="{{ old(
                                    'department',
                                    $user->department
                                ) }}"
                                maxlength="100"
                                required>

                            @error('department')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    @endif

                    <div class="col-12">

                        <hr class="my-0">

                    </div>

                    <div class="col-12">

                        <label for="current_password"
                               class="form-label">

                            Confirm Current Password *

                        </label>

                        <input
                            type="password"
                            name="current_password"
                            id="current_password"
                            class="form-control @error('current_password') is-invalid @enderror"
                            autocomplete="current-password"
                            placeholder="Enter your current password"
                            required>

                        @error('current_password')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                        <div class="form-text">

                            Your current password is required
                            to authorize profile changes.

                        </div>

                    </div>

                    <div class="col-12">

                        <button type="submit"
                                class="btn btn-portal">

                            <i class="bi bi-check2-circle me-2"></i>

                            Save Changes

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection