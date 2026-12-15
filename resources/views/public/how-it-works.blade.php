@extends('layouts.public')

@section('title', 'How It Works')

@section('content')

<section class="page-banner">

    <div class="container">

        <span class="eyebrow">Complaint Process</span>

        <h1>How It Works</h1>

        <p>
            Understand how complaints move through the system.
        </p>

    </div>

</section>

<section class="section-space">

    <div class="container">

        @php
            $steps = [
                [
                    'Register Your Account',
                    'Provide your name, student ID, email address and department to create a student account.',
                    'bi-person-plus',
                ],
                [
                    'Submit a Complaint',
                    'Select the relevant complaint category, provide a title and description, and attach supporting evidence if required.',
                    'bi-file-earmark-plus',
                ],
                [
                    'Receive a Tracking ID',
                    'Every successfully submitted complaint receives a unique tracking reference.',
                    'bi-fingerprint',
                ],
                [
                    'Administrator Review',
                    'An administrator reviews the complaint and records appropriate progress updates.',
                    'bi-clipboard-check',
                ],
                [
                    'Monitor Progress',
                    'Sign in to review your complaint status, history and administrator responses.',
                    'bi-activity',
                ],
                [
                    'Review the Final Outcome',
                    'Read the outcome once the complaint has been resolved or rejected.',
                    'bi-check2-circle',
                ],
            ];
        @endphp

        <div class="row g-4">

            @foreach($steps as [$title, $description, $icon])

                <div class="col-md-6 col-lg-4">

                    <article class="feature-card">

                        <div class="d-flex justify-content-between
                                    align-items-center mb-3">

                            <span class="feature-icon icon-purple">

                                <i class="bi {{ $icon }}"></i>

                            </span>

                            <span class="portal-muted fw-bold">

                                STEP {{ str_pad(
                                    $loop->iteration,
                                    2,
                                    '0',
                                    STR_PAD_LEFT
                                ) }}

                            </span>

                        </div>

                        <h2 class="h5">{{ $title }}</h2>

                        <p class="portal-muted mb-0">
                            {{ $description }}
                        </p>

                    </article>

                </div>

            @endforeach

        </div>

        <div class="portal-card mt-5">

            <h2 class="h4 mb-4">
                Understanding Complaint Statuses
            </h2>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th scope="col">Status</th>
                            <th scope="col">Description</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $descriptions = [
                                'pending' => 'Complaint submitted and awaiting review.',
                                'under_review' => 'Complaint information is being evaluated.',
                                'in_progress' => 'Corrective action is underway.',
                                'resolved' => 'Complaint resolution has been recorded.',
                                'rejected' => 'The administrator has declined the complaint.',
                            ];
                        @endphp

                        @foreach(App\Enums\ComplaintStatus::cases() as $status)

                            <tr>

                                <td>
                                    <x-status-badge :status="$status" />
                                </td>

                                <td class="portal-muted">
                                    {{ $descriptions[$status->value] }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</section>

@endsection