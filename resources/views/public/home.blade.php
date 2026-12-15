@extends('layouts.public')

@section('title', 'University Complaint Portal')

@section('content')

<section class="hero-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-7">

                <span class="hero-tag">
                    <i class="bi bi-mortarboard-fill"></i>
                    UNIVERSITY COMPLAINT PORTAL
                </span>

                <h1 class="hero-title fw-bold">

                    Your voice matters.

                    <span class="text-gradient d-block">
                        Make it heard.
                    </span>

                </h1>

                <p class="hero-description">

                    A centralized university complaint management
                    system designed to help students raise concerns,
                    track their progress and communicate with
                    administrators through one organized platform.

                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">

                    @guest

                        <a href="{{ route('student.register') }}"
                           class="btn btn-portal">

                            Get Started
                            <i class="bi bi-arrow-right ms-2"></i>

                        </a>

                    @else

                        <a href="{{ route('dashboard') }}"
                           class="btn btn-portal">

                            Open Dashboard
                            <i class="bi bi-arrow-right ms-2"></i>

                        </a>

                    @endguest

                    <a href="{{ route('how-it-works') }}"
                       class="btn btn-portal-outline">

                        <i class="bi bi-play-circle me-2"></i>

                        How It Works

                    </a>

                </div>

                <div class="d-flex flex-wrap gap-4 mt-4 hero-note">

                    <span>
                        <i class="bi bi-shield-check text-success me-1"></i>
                        Role-Based Access
                    </span>

                    <span>
                        <i class="bi bi-clock-history text-accent me-1"></i>
                        Complaint History
                    </span>

                    <span>
                        <i class="bi bi-database text-info me-1"></i>
                        Centralized Records
                    </span>

                </div>

            </div>

            <div class="col-lg-5">

                <div class="hero-preview">

                    <div class="d-flex justify-content-between
                                align-items-start mb-4">

                        <div>

                            <h2 class="h5 mb-1">
                                Complaint Progress
                            </h2>

                            <div class="small portal-muted">
                                Example tracking workflow
                            </div>

                        </div>

                        <span class="badge status-resolved">
                            Preview
                        </span>

                    </div>

                    @php
                        $preview = [
                            [
                                'Complaint Submitted',
                                'Complaint registered successfully',
                                'bi-file-earmark-check',
                                'purple',
                            ],
                            [
                                'Under Review',
                                'Information is being evaluated',
                                'bi-search',
                                'blue',
                            ],
                            [
                                'In Progress',
                                'Corrective action initiated',
                                'bi-hourglass-split',
                                'warning',
                            ],
                            [
                                'Resolved',
                                'Complaint outcome recorded',
                                'bi-check-circle',
                                'green',
                            ],
                        ];
                    @endphp

                    @foreach($preview as [$title, $description, $icon, $color])

                        <div class="preview-row">

                            <span class="preview-icon icon-{{ $color }}">

                                <i class="bi {{ $icon }}"></i>

                            </span>

                            <div>

                                <div class="fw-semibold">
                                    {{ $title }}
                                </div>

                                <div class="small portal-muted">
                                    {{ $description }}
                                </div>

                            </div>

                        </div>

                    @endforeach

                    <div class="small portal-muted mt-3">

                        <i class="bi bi-info-circle me-1"></i>

                        Illustrative preview, not an actual student complaint.

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="section-space section-divider">

    <div class="container">

        <div class="section-heading">

            <span class="eyebrow">Platform Features</span>

            <h2>
                A better complaint management experience
            </h2>

            <p>

                Designed to organize the complaint handling process
                while maintaining clear communication between
                students and university administrators.

            </p>

        </div>

        @php
            $features = [
                [
                    'Easy Complaint Submission',
                    'Submit categorized complaints with relevant information and supporting documents.',
                    'bi-file-earmark-plus',
                    'purple',
                ],
                [
                    'Complaint Tracking',
                    'Use a unique tracking ID to locate your own complaints and monitor their status.',
                    'bi-activity',
                    'blue',
                ],
                [
                    'Protected Accounts',
                    'Separate student and administrator permissions help protect private information.',
                    'bi-shield-lock',
                    'green',
                ],
                [
                    'Priority Management',
                    'Organize complaints according to low, medium and high priority levels.',
                    'bi-flag',
                    'warning',
                ],
                [
                    'Communication History',
                    'Review administrator responses and previously recorded complaint activities.',
                    'bi-chat-square-text',
                    'blue',
                ],
                [
                    'Reports and Analytics',
                    'Use database-driven statistics to understand complaint trends and categories.',
                    'bi-bar-chart',
                    'purple',
                ],
            ];
        @endphp

        <div class="row g-4">

            @foreach($features as [$title, $description, $icon, $color])

                <div class="col-md-6 col-lg-4">

                    <article class="feature-card">

                        <span class="feature-icon icon-{{ $color }} mb-3">

                            <i class="bi {{ $icon }}"></i>

                        </span>

                        <h3 class="h5">{{ $title }}</h3>

                        <p class="portal-muted mb-0">
                            {{ $description }}
                        </p>

                    </article>

                </div>

            @endforeach

        </div>

    </div>

</section>

<section class="section-space bg-surface section-divider">

    <div class="container">

        <div class="section-heading">

            <span class="eyebrow">Simple Process</span>

            <h2>From submission to resolution</h2>

            <p>
                Follow a structured complaint management process.
            </p>

        </div>

        @php
            $steps = [
                ['Create Account', 'Register and sign in as a student.'],
                ['Submit Complaint', 'Choose a category and provide complaint details.'],
                ['Track Progress', 'Review status changes and administrator responses.'],
                ['View Outcome', 'Read the final outcome of your complaint.'],
            ];
        @endphp

        <div class="row g-4">

            @foreach($steps as [$title, $description])

                <div class="col-sm-6 col-lg-3">

                    <div class="portal-card h-100">

                        <span class="step-number">
                            {{ $loop->iteration }}
                        </span>

                        <h3 class="h5">{{ $title }}</h3>

                        <p class="portal-muted mb-0">
                            {{ $description }}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

<section class="section-space">

    <div class="container">

        <div class="cta-panel">

            <div class="row align-items-center g-4">

                <div class="col-lg-8">

                    <span class="eyebrow">Student Support</span>

                    <h2 class="mb-3">
                        Take the first step towards a resolution.
                    </h2>

                    <p class="portal-muted mb-0">

                        Access your personal complaint portal
                        to manage your university concerns.

                    </p>

                </div>

                <div class="col-lg-4 text-lg-end">

                    <a class="btn btn-portal"
                       href="{{ auth()->check()
                           ? route('dashboard')
                           : route('student.login') }}">

                        Access Portal
                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection