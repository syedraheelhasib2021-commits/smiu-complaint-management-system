@extends('layouts.dashboard')

@section('title', auth()->user()->isAdmin()
    ? 'Administrator Dashboard'
    : 'Student Dashboard')

@section('content')

<div class="mb-4">

    <span class="eyebrow">
        Account Overview
    </span>

    <h1 class="h2 mb-2">

        Welcome, {{ auth()->user()->name }}

    </h1>

    <p class="portal-muted mb-0">

        You are signed in to your assigned university
        complaint management portal.

    </p>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">

        <x-stat-card
            label="Account Role"
            :value="ucfirst(auth()->user()->role)"
            icon="bi-person-badge"
            color="purple" />

    </div>

    <div class="col-md-4">

        <x-stat-card
            label="Account Status"
            value="Active"
            icon="bi-shield-check"
            color="green" />

    </div>

    <div class="col-md-4">

        <x-stat-card
            :label="auth()->user()->isStudent() ? 'Student ID' : 'Access Level'"
            :value="auth()->user()->isStudent() ? auth()->user()->student_id : 'Administrator'"
            icon="bi-fingerprint"
            color="blue" />

    </div>

</div>

<div class="portal-card">

    <h2 class="h5 mb-4">

        <i class="bi bi-person-circle text-accent me-2"></i>

        Account Information

    </h2>

    <div class="table-responsive">

        <table class="table align-middle">

            <tbody>

                <tr>
                    <th scope="row">Full Name</th>
                    <td>{{ auth()->user()->name }}</td>
                </tr>

                <tr>
                    <th scope="row">Email Address</th>
                    <td>{{ auth()->user()->email }}</td>
                </tr>

                <tr>
                    <th scope="row">Role</th>
                    <td>{{ ucfirst(auth()->user()->role) }}</td>
                </tr>

                <tr>
                    <th scope="row">Account Status</th>

                    <td>
                        <span class="badge status-resolved">
                            Active
                        </span>
                    </td>
                </tr>

                @if(auth()->user()->isStudent())

                    <tr>
                        <th scope="row">Student ID</th>
                        <td>{{ auth()->user()->student_id }}</td>
                    </tr>

                    <tr>
                        <th scope="row">Department</th>
                        <td>{{ auth()->user()->department }}</td>
                    </tr>

                @endif

                <tr>
                    <th scope="row">Account Created</th>

                    <td>

                        {{ auth()->user()->created_at->format('d M Y') }}

                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

<div class="portal-card mt-4">

    <div class="d-flex align-items-start gap-3">

        <span class="feature-icon icon-blue">

            <i class="bi bi-info-circle"></i>

        </span>

        <div>

            <h2 class="h5">Portal Development</h2>

            <p class="portal-muted mb-0">

                Authentication and account access are available.
                Complaint management and analytics modules
                will be enabled as their backend features
                are completed.

            </p>

        </div>

    </div>

</div>

@endsection