@extends('layouts.dashboard')

@section('title', 'Edit Complaint')

@section('content')

<div class="mb-4">

    <a href="{{ route(
            'student.complaints.show',
            $complaint
        ) }}"
       class="small d-inline-block mb-3">

        <i class="bi bi-arrow-left me-1"></i>
        Back to Complaint Details

    </a>

    <div class="eyebrow">Complaint Management</div>

    <h1 class="h2 mb-2">
        Edit Complaint
    </h1>

    <p class="portal-muted mb-0">

        Tracking ID:
        <strong class="text-accent">
            {{ $complaint->tracking_id }}
        </strong>

    </p>

</div>

<div class="row">

    <div class="col-xl-9">

        <div class="alert alert-warning mb-4">

            <i class="bi bi-info-circle me-2"></i>

            Only pending complaints can be edited.
            Your changes will be recorded in the
            complaint history.

        </div>

        <div class="portal-card">

            <h2 class="h5 mb-4">
                Update Complaint Information
            </h2>

            <form
                method="POST"
                action="{{ route(
                    'student.complaints.update',
                    $complaint
                ) }}"
                enctype="multipart/form-data">

                @csrf

                @method('PATCH')

                @include('student.complaints.form', [
                    'complaint' => $complaint,

                    'buttonLabel' => 'Save Changes',

                    'cancelUrl' => route(
                        'student.complaints.show',
                        $complaint
                    ),
                ])

            </form>

        </div>

    </div>

</div>

@endsection