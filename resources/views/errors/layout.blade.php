@extends('layouts.base')

@section('body-class', 'd-flex flex-column min-vh-100')

@section('body')

<main class="flex-grow-1 d-flex align-items-center py-5">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-md-9 col-lg-7 text-center">

                <span class="brand-icon mb-4">

                    <i class="bi bi-mortarboard"></i>

                </span>

                <div class="error-code mb-3">

                    @yield('code')

                </div>

                <h1 class="h2 mb-3">

                    @yield('heading')

                </h1>

                <p class="portal-muted mb-4">

                    @yield('message')

                </p>

                <div class="d-flex flex-wrap
                            justify-content-center gap-3">

                    <a href="{{ url('/') }}"
                       class="btn btn-portal">

                        <i class="bi bi-house-door me-2"></i>

                        Return Home

                    </a>

                    @auth

                        <a href="{{ url('/dashboard') }}"
                           class="btn btn-portal-outline">

                            Open Dashboard

                        </a>

                    @endauth

                </div>

                <div class="portal-muted small mt-5">

                    SMIU Complaint Management System

                </div>

            </div>

        </div>

    </div>

</main>

@endsection