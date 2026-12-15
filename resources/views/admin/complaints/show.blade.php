@extends('layouts.dashboard')

@section('title', 'Review Complaint')

@section('content')

<div class="mb-4">

    <a href="{{ route('admin.complaints.index') }}"
       class="small d-inline-block mb-3">

        <i class="bi bi-arrow-left me-1"></i>
        Back to All Complaints

    </a>

    <div class="d-flex flex-wrap justify-content-between
                align-items-start gap-3">

        <div>

            <span class="eyebrow">Complaint Review</span>

            <h1 class="h2 mb-2 text-break">
                {{ $complaint->title }}
            </h1>

            <div class="d-flex flex-wrap align-items-center gap-2">

                <strong class="text-accent">
                    {{ $complaint->tracking_id }}
                </strong>

                <x-status-badge
                    :status="$complaint->status"
                    :withdrawn="$complaint->isWithdrawn()" />

                <x-priority-badge
                    :priority="$complaint->priority" />

            </div>

        </div>

        <a href="{{ route('admin.students.show', $student) }}"
           class="btn btn-portal-outline">

            <i class="bi bi-person me-2"></i>
            View Student Profile

        </a>

    </div>

</div>

@if($complaint->isWithdrawn())

    <div class="alert alert-secondary">

        <i class="bi bi-info-circle me-2"></i>

        This complaint has been withdrawn by the student.

        It is retained for historical purposes and
        cannot be processed further.

    </div>

@endif

<div class="row g-4">

    <div class="col-xl-8">

        <!-- Student Information -->

        <div class="portal-card mb-4">

            <h2 class="h5 mb-4">

                <i class="bi bi-person-circle text-accent me-2"></i>
                Student Information

            </h2>

            <div class="row g-4">

                <div class="col-sm-6">

                    <div class="portal-muted small">Full Name</div>

                    <strong>{{ $student->name }}</strong>

                </div>

                <div class="col-sm-6">

                    <div class="portal-muted small">Student ID</div>

                    <strong>{{ $student->student_id }}</strong>

                </div>

                <div class="col-sm-6">

                    <div class="portal-muted small">Email Address</div>

                    <div class="text-break">
                        {{ $student->email }}
                    </div>

                </div>

                <div class="col-sm-6">

                    <div class="portal-muted small">Department</div>

                    {{ $student->department }}

                </div>

                <div class="col-sm-6">

                    <div class="portal-muted small">Phone Number</div>

                    {{ $student->phone ?? 'Not provided' }}

                </div>

                <div class="col-sm-6">

                    <div class="portal-muted small mb-1">
                        Account Status
                    </div>

                    <span class="badge {{ $student->isActive()
                        ? 'status-resolved'
                        : 'status-rejected' }}">

                        {{ $student->isActive()
                            ? 'Active'
                            : 'Inactive' }}

                    </span>

                </div>

            </div>

        </div>

        <!-- Complaint Information -->

        <div class="portal-card mb-4">

            <h2 class="h5 mb-4">

                <i class="bi bi-file-earmark-text text-accent me-2"></i>
                Complaint Information

            </h2>

            <div class="row g-4 mb-4">

                <div class="col-sm-6">

                    <div class="portal-muted small">Category</div>

                    <strong>
                        {{ $complaint->category->name }}
                    </strong>

                </div>

                <div class="col-sm-6">

                    <div class="portal-muted small">Tracking ID</div>

                    <strong class="text-break">
                        {{ $complaint->tracking_id }}
                    </strong>

                </div>

                <div class="col-sm-6">

                    <div class="portal-muted small">Submitted On</div>

                    {{ $complaint->created_at->format(
                        'd M Y, h:i A'
                    ) }}

                </div>

                <div class="col-sm-6">

                    <div class="portal-muted small">Last Updated</div>

                    {{ $complaint->updated_at->format(
                        'd M Y, h:i A'
                    ) }}

                </div>

            </div>

            <hr>

            <h3 class="h6 mt-4">Complaint Description</h3>

            <p class="portal-muted text-break mb-0"
               style="white-space: pre-wrap;">{{ $complaint->description }}</p>

        </div>

        <!-- Attachments -->

        <div class="portal-card mb-4">

            <h2 class="h5 mb-4">

                <i class="bi bi-paperclip text-accent me-2"></i>
                Supporting Attachments

            </h2>

            @forelse($complaint->attachments as $attachment)

                <div class="preview-row">

                    <span class="preview-icon icon-blue">
                        <i class="bi bi-file-earmark"></i>
                    </span>

                    <div class="flex-grow-1 text-break">

                        <div class="fw-semibold">
                            {{ $attachment->original_name }}
                        </div>

                        <div class="portal-muted small">
                            {{ $attachment->formattedSize() }}
                        </div>

                    </div>

                    <a href="{{ route(
                        'attachments.download',
                        $attachment
                    ) }}"
                       class="btn btn-sm btn-portal-outline">

                        <i class="bi bi-download me-1"></i>
                        Download

                    </a>

                </div>

            @empty

                <p class="portal-muted mb-0">
                    No supporting files have been uploaded.
                </p>

            @endforelse

        </div>

        <!-- Response History -->

        <div class="portal-card mb-4">

            <h2 class="h5 mb-4">

                <i class="bi bi-chat-square-text text-accent me-2"></i>
                Administrator Responses

            </h2>

            @forelse($complaint->responses as $response)

                <article class="border rounded-3 p-3 mb-3"
                         style="border-color: #334155 !important;">

                    <div class="d-flex align-items-center gap-3 mb-3">

                        <span class="account-avatar">
                            <i class="bi bi-shield-check"></i>
                        </span>

                        <div>

                            <div class="fw-semibold">

                                {{ $response->admin?->name
                                    ?? 'Administrator' }}

                            </div>

                            <div class="portal-muted small">

                                {{ $response->created_at->format(
                                    'd M Y, h:i A'
                                ) }}

                            </div>

                        </div>

                    </div>

                    <p class="portal-muted text-break mb-0"
                       style="white-space: pre-wrap;">{{ $response->message }}</p>

                </article>

            @empty

                <x-empty-state
                    title="No responses yet"
                    message="Administrator responses will appear here."
                    icon="bi-chat-square-text" />

            @endforelse

        </div>

        <!-- Send Response -->

        @can('respond', $complaint)

            <div class="portal-card">

                <h2 class="h5 mb-3">

                    <i class="bi bi-send text-accent me-2"></i>
                    Send Administrator Response

                </h2>

                <p class="portal-muted small">

                    Your response will be visible to the student
                    through their complaint details page.

                </p>

                <form method="POST"
                      action="{{ route(
                          'admin.complaints.respond',
                          $complaint
                      ) }}"
                      data-confirm="Send this response to the student?">

                    @csrf

                    <label for="message" class="form-label">
                        Response Message *
                    </label>

                    <textarea
                        name="message"
                        id="message"
                        class="form-control @error('message') is-invalid @enderror"
                        rows="5"
                        minlength="5"
                        maxlength="3000"
                        placeholder="Enter a clear and professional response..."
                        required>{{ old('message') }}</textarea>

                    @error('message')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                    <div class="form-text mb-4">
                        Maximum 3000 characters.
                    </div>

                    <button type="submit"
                            class="btn btn-portal">

                        <i class="bi bi-send me-2"></i>
                        Send Response

                    </button>

                </form>

            </div>

        @endcan

    </div>

    <div class="col-xl-4">

        <!-- Status Controls -->

        <div class="portal-card mb-4">

            <h2 class="h5 mb-3">

                <i class="bi bi-arrow-repeat text-accent me-2"></i>
                Update Complaint Status

            </h2>

            <div class="mb-4">

                <div class="portal-muted small mb-2">
                    Current Status
                </div>

                <x-status-badge
                    :status="$complaint->status"
                    :withdrawn="$complaint->isWithdrawn()" />

            </div>

            @can('updateStatus', $complaint)

                @if(count($allowedStatuses) > 0)

                    <form method="POST"
                          action="{{ route(
                              'admin.complaints.status',
                              $complaint
                          ) }}"
                          data-confirm="Are you sure you want to update this complaint status?">

                        @csrf

                        @method('PATCH')

                        <input
                            type="hidden"
                            name="expected_status"
                            value="{{ $complaint->status->value }}">

                        <div class="mb-3">

                            <label for="status" class="form-label">
                                New Status *
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>

                                <option value="">
                                    Select new status
                                </option>

                                @foreach($allowedStatuses as $status)

                                    <option
                                        value="{{ $status->value }}"
                                        @selected(
                                            old('status') === $status->value
                                        )>

                                        {{ $status->label() }}

                                    </option>

                                @endforeach

                            </select>

                            @error('status')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                        <div class="mb-3">

                            <label for="notes"
                                   class="form-label">

                                Status Notes

                            </label>

                            <textarea
                                name="notes"
                                id="notes"
                                class="form-control @error('notes') is-invalid @enderror"
                                rows="4"
                                maxlength="1000"
                                placeholder="Explain the reason for this update...">{{ old('notes') }}</textarea>

                            @error('notes')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                            <div class="form-text">

                                Required when resolving or
                                rejecting a complaint.

                                These notes are visible to the student.

                            </div>

                        </div>

                        <button type="submit"
                                class="btn btn-portal w-100">

                            <i class="bi bi-check2-circle me-2"></i>
                            Update Status

                        </button>

                    </form>

                @endif

            @else

                <div class="alert alert-secondary mb-0">

                    This complaint cannot undergo any
                    further status changes.

                </div>

            @endcan

        </div>

        <!-- Complaint History -->

        <div class="portal-card">

            <h2 class="h5 mb-4">

                <i class="bi bi-clock-history text-accent me-2"></i>
                Complaint History

            </h2>

            <x-complaint-timeline
                :histories="$complaint->statusHistories" />

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const status = document.getElementById('status');
        const notes = document.getElementById('notes');

        if (!status || !notes) {
            return;
        }

        function updateRequirements() {

            notes.required = [
                'resolved',
                'rejected'
            ].includes(status.value);
        }

        status.addEventListener(
            'change',
            updateRequirements
        );

        updateRequirements();
    });
</script>

@endpush