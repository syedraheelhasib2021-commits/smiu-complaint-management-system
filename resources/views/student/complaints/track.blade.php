@extends('layouts.dashboard')

@section('title', 'Track Complaint')

@section('content')

<div class="mb-4">

    <span class="eyebrow">Complaint Tracking</span>

    <h1 class="h2 mb-2">
        Track a Complaint
    </h1>

    <p class="portal-muted mb-0">

        Enter your complaint tracking ID to review
        its current status and activity history.

    </p>

</div>

<div class="portal-card mb-4">

    <div class="d-flex align-items-start gap-3 mb-4">

        <span class="feature-icon icon-purple">

            <i class="bi bi-search"></i>

        </span>

        <div>

            <h2 class="h5 mb-1">
                Find Your Complaint
            </h2>

            <p class="portal-muted small mb-0">

                Tracking IDs are assigned when complaints
                are submitted successfully.

            </p>

        </div>

    </div>

    <form method="GET"
          action="{{ route('student.complaints.track') }}">

        <label for="tracking_id" class="form-label">
            Complaint Tracking ID
        </label>

        <div class="row g-3">

            <div class="col-md-9">

                <input
                    type="text"
                    name="tracking_id"
                    id="tracking_id"
                    class="form-control @error('tracking_id') is-invalid @enderror"
                    value="{{ $trackingId }}"
                    placeholder="Example: SMIU-DEMO-0001"
                    maxlength="50"
                    required>

                @error('tracking_id')

                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>

                @enderror

            </div>

            <div class="col-md-3">

                <button type="submit"
                        class="btn btn-portal w-100">

                    <i class="bi bi-search me-2"></i>

                    Track

                </button>

            </div>

        </div>

        <div class="form-text mt-3">

            For privacy, you can only track complaints
            submitted through your own student account.

        </div>

    </form>

</div>

@if($searched && !$complaint)

    <div class="portal-card">

        <x-empty-state
            title="Complaint Not Found"
            message="No complaint matching this tracking ID was found in your account. Check the tracking ID and try again."
            icon="bi-search"
            :action-url="route('student.complaints.index')"
            action-label="View My Complaints" />

    </div>

@endif

@if($complaint)

    <div class="row g-4">

        <div class="col-xl-7">

            <div class="portal-card">

                <div class="d-flex justify-content-between
                            align-items-center mb-4">

                    <h2 class="h5 mb-0">
                        Complaint Found
                    </h2>

                    <x-status-badge
                        :status="$complaint->status"
                        :withdrawn="$complaint->isWithdrawn()" />

                </div>

                <h3 class="h4 mb-3 text-break">

                    {{ $complaint->title }}

                </h3>

                <div class="table-responsive mb-4">

                    <table class="table">

                        <tbody>

                            <tr>

                                <th scope="row">Tracking ID</th>

                                <td class="text-accent">

                                    {{ $complaint->tracking_id }}

                                </td>

                            </tr>

                            <tr>

                                <th scope="row">Category</th>

                                <td>

                                    {{ $complaint->category->name }}

                                </td>

                            </tr>

                            <tr>

                                <th scope="row">Priority</th>

                                <td>

                                    <x-priority-badge
                                        :priority="$complaint->priority" />

                                </td>

                            </tr>

                            <tr>

                                <th scope="row">Submitted</th>

                                <td>

                                    {{ $complaint->created_at->format(
                                        'd M Y'
                                    ) }}

                                </td>

                            </tr>

                            <tr>

                                <th scope="row">Last Updated</th>

                                <td>

                                    {{ $complaint->updated_at->format(
                                        'd M Y, h:i A'
                                    ) }}

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

                <a
                    href="{{ route(
                        'student.complaints.show',
                        $complaint
                    ) }}"
                    class="btn btn-portal">

                    View Full Complaint Details

                    <i class="bi bi-arrow-right ms-2"></i>

                </a>

            </div>

        </div>

        <div class="col-xl-5">

            <div class="portal-card">

                <h2 class="h5 mb-4">

                    <i class="bi bi-clock-history
                              text-accent me-2"></i>

                    Complaint Timeline

                </h2>

                <x-complaint-timeline
                    :histories="$complaint->statusHistories" />

            </div>

        </div>

    </div>

@endif

@endsection