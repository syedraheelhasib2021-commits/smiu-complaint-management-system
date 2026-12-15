@extends('layouts.public')

@section('title', 'About the System')

@section('content')

<section class="page-banner">

    <div class="container">

        <span class="eyebrow">About Us</span>

        <h1>About the Complaint Management System</h1>

        <p>

            A structured digital approach to university complaint
            handling, designed as a Web Engineering academic project.

        </p>

    </div>

</section>

<section class="section-space">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-7">

                <article class="portal-card h-100">

                    <span class="eyebrow">Project Introduction</span>

                    <h2 class="h3">
                        Bringing complaint management into one platform
                    </h2>

                    <p class="portal-muted">

                        Traditional complaint handling may involve
                        manual records, disconnected communication
                        channels and difficulty monitoring the
                        progress of reported issues.

                    </p>

                    <p class="portal-muted">

                        This academic system demonstrates how a
                        centralized web application can organize
                        student complaints, administrator responses,
                        complaint statuses and historical records.

                    </p>

                    <p class="portal-muted mb-0">

                        The application uses Laravel, PHP,
                        Bootstrap and MySQL, following the
                        Model-View-Controller architecture.

                    </p>

                </article>

            </div>

            <div class="col-lg-5">

                <article class="portal-card h-100">

                    <span class="feature-icon icon-purple mb-3">

                        <i class="bi bi-bullseye"></i>

                    </span>

                    <h2 class="h4">Project Objectives</h2>

                    @foreach([
                        'Simplify complaint submission',
                        'Provide transparent status tracking',
                        'Organize administrator responses',
                        'Maintain complaint history',
                        'Demonstrate secure web development',
                        'Support database-driven reporting'
                    ] as $objective)

                        <div class="d-flex gap-2 mb-3">

                            <i class="bi bi-check-circle-fill text-success"></i>

                            <span>{{ $objective }}</span>

                        </div>

                    @endforeach

                </article>

            </div>

        </div>

        <div class="row g-4 mt-2">

            <div class="col-md-6">

                <article class="feature-card">

                    <span class="feature-icon icon-blue mb-3">

                        <i class="bi bi-mortarboard"></i>

                    </span>

                    <h2 class="h4">Student Portal</h2>

                    <p class="portal-muted">

                        Students can manage their own accounts
                        and, once the complaint module is completed,
                        submit complaints, attach documents and
                        monitor administrator responses.

                    </p>

                    <a href="{{ route('student.login') }}">
                        Access Student Portal
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </article>

            </div>

            <div class="col-md-6">

                <article class="feature-card">

                    <span class="feature-icon icon-purple mb-3">

                        <i class="bi bi-shield-check"></i>

                    </span>

                    <h2 class="h4">Administrator Portal</h2>

                    <p class="portal-muted">

                        The administrator module is designed for
                        managing complaints, responding to students,
                        organizing categories and reviewing
                        complaint statistics.

                    </p>

                    <a href="{{ route('admin.login') }}">
                        Access Administrator Portal
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </article>

            </div>

        </div>

    </div>

</section>

@endsection