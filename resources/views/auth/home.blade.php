@extends('layouts.auth')

@section('title', 'Welcome')

@section('content')

<div class="row justify-content-center">

    <div class="col-12 col-lg-8">

        <div class="auth-card text-center py-5">

            <span class="auth-icon mb-4">
                <i class="bi bi-mortarboard"></i>
            </span>

            <div class="text-uppercase small
                        portal-muted mb-3">
                University Complaint Portal
            </div>

            <h1 class="display-6 fw-bold mb-3">
                SMIU Complaint Management System
            </h1>

            <p class="portal-muted mx-auto mb-4"
               style="max-width: 540px;">

                A centralized platform for students to submit
                complaints, monitor their progress and communicate
                with university administrators.

            </p>

            @guest

                <div class="d-flex flex-wrap
                            justify-content-center gap-3">

                    <a href="{{ route('student.login') }}"
                       class="btn btn-portal">

                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Student Login

                    </a>

                    <a href="{{ route('student.register') }}"
                       class="btn btn-outline-light">

                        Register Account

                    </a>

                </div>

                <div class="mt-4">

                    <a href="{{ route('admin.login') }}">

                        <i class="bi bi-shield-lock me-1"></i>
                        Administrator Login

                    </a>

                </div>

            @else

                <a href="{{ route('dashboard') }}"
                   class="btn btn-portal">

                    <i class="bi bi-speedometer2 me-2"></i>
                    Open Dashboard

                </a>

                <form method="POST"
                      action="{{ route('logout') }}"
                      class="mt-3">

                    @csrf

                    <button type="submit"
                            class="btn btn-outline-light">

                        Logout

                    </button>

                </form>

            @endguest

        </div>

    </div>

</div>

@endsection