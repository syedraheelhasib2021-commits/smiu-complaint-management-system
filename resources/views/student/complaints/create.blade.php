@extends('layouts.dashboard')

@section('title', 'Submit Complaint')

@section('content')

<div class="mb-4">

    <a href="{{ route('student.complaints.index') }}"
       class="small d-inline-block mb-3">

        <i class="bi bi-arrow-left me-1"></i>
        Back to My Complaints

    </a>

    <div class="eyebrow">New Complaint</div>

    <h1 class="h2 mb-2">
        Submit a New Complaint
    </h1>

    <p class="portal-muted mb-0">

        Provide accurate and complete information
        about your university-related concern.

    </p>

</div>

<div class="row g-4">

    <div class="col-xl-9">

        <div class="portal-card">

            <h2 class="h5 mb-4">

                <i class="bi bi-file-earmark-text
                          text-accent me-2"></i>

                Complaint Information

            </h2>

            <form
                method="POST"
                action="{{ route('student.complaints.store') }}"
                enctype="multipart/form-data">

                @csrf

                @include('student.complaints.form', [
                    'buttonLabel' => 'Submit Complaint',
                    'cancelUrl' => route(
                        'student.complaints.index'
                    ),
                ])

            </form>

        </div>

    </div>

    <div class="col-xl-3">

        <div class="portal-card">

            <span class="feature-icon icon-purple mb-3">

                <i class="bi bi-lightbulb"></i>

            </span>

            <h2 class="h5">
                Submission Guidelines
            </h2>

            <ul class="small portal-muted ps-3 mb-0">

                <li class="mb-3">
                    Select the most relevant category.
                </li>

                <li class="mb-3">
                    Use a clear and descriptive title.
                </li>

                <li class="mb-3">
                    Explain the issue with relevant details.
                </li>

                <li class="mb-3">
                    Select an appropriate priority.
                </li>

                <li>
                    Attach supporting evidence when appropriate.
                </li>

            </ul>

        </div>

    </div>

</div>

@endsection