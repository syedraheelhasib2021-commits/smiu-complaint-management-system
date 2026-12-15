@extends('layouts.dashboard')

@section('title', 'Complaint Details')

@section('content')

<div class="mb-4">

    <a href="{{ route('student.complaints.index') }}"
       class="small d-inline-block mb-3">

        <i class="bi bi-arrow-left me-1"></i>
        Back to My Complaints

    </a>

    <div class="d-flex flex-wrap justify-content-between
                align-items-start gap-3">

        <div>

            <span class="eyebrow">
                Complaint Details
            </span>

            <h1 class="h2 mb-2 text-break">

                {{ $complaint->title }}

            </h1>

            <div class="d-flex flex-wrap align-items-center gap-2">

                <span class="text-accent fw-semibold">

                    {{ $complaint->tracking_id }}

                </span>

                <x-status-badge
                    :status="$complaint->status"
                    :withdrawn="$complaint->isWithdrawn()" />

                <x-priority-badge
                    :priority="$complaint->priority" />

            </div>

        </div>

        <div class="d-flex flex-wrap gap-2">

            @can('update', $complaint)

                <a
                    href="{{ route(
                        'student.complaints.edit',
                        $complaint
                    ) }}"
                    class="btn btn-portal-outline">

                    <i class="bi bi-pencil me-2"></i>
                    Edit Complaint

                </a>

            @endcan

            @can('withdraw', $complaint)

                <form
                    method="POST"
                    action="{{ route(
                        'student.complaints.withdraw',
                        $complaint
                    ) }}"
                    data-confirm="Are you sure you want to withdraw this complaint? This action cannot be reversed through the student portal.">

                    @csrf

                    @method('PATCH')

                    <button type="submit"
                            class="btn btn-outline-danger">

                        <i class="bi bi-dash-circle me-2"></i>

                        Withdraw Complaint

                    </button>

                </form>

            @endcan

        </div>

    </div>

</div>

@if($complaint->isWithdrawn())

    <div class="alert alert-secondary">

        <i class="bi bi-info-circle me-2"></i>

        This complaint was withdrawn on

        {{ $complaint->withdrawn_at->format('d M Y, h:i A') }}.

        It is retained as part of your complaint history.

    </div>

@endif

<div class="row g-4">

    <div class="col-xl-8">

        <div class="portal-card mb-4">

            <h2 class="h5 mb-4">

                <i class="bi bi-file-earmark-text
                          text-accent me-2"></i>

                Complaint Information

            </h2>

            <div class="row g-4 mb-4">

                <div class="col-sm-6">

                    <div class="portal-muted small mb-1">
                        Tracking ID
                    </div>

                    <div class="fw-semibold text-break">
                        {{ $complaint->tracking_id }}
                    </div>

                </div>

                <div class="col-sm-6">

                    <div class="portal-muted small mb-1">
                        Category
                    </div>

                    <div class="fw-semibold">
                        {{ $complaint->category->name }}
                    </div>

                </div>

                <div class="col-sm-6">

                    <div class="portal-muted small mb-1">
                        Submitted On
                    </div>

                    <div class="fw-semibold">

                        {{ $complaint->created_at->format(
                            'd M Y, h:i A'
                        ) }}

                    </div>

                </div>

                <div class="col-sm-6">

                    <div class="portal-muted small mb-1">
                        Last Updated
                    </div>

                    <div class="fw-semibold">

                        {{ $complaint->updated_at->format(
                            'd M Y, h:i A'
                        ) }}

                    </div>

                </div>

            </div>

            <hr>

            <h3 class="h6 mt-4">
                Complaint Description
            </h3>

            <p class="portal-muted mb-0 text-break"
               style="white-space: pre-wrap;">{{ $complaint->description }}</p>

        </div>

        <div class="portal-card mb-4">

            <div class="d-flex justify-content-between
                        align-items-center mb-4">

                <h2 class="h5 mb-0">

                    <i class="bi bi-paperclip text-accent me-2"></i>

                    Supporting Attachments

                </h2>

                <span class="badge status-in_progress">

                    {{ $complaint->attachments->count() }}

                </span>

            </div>

            @forelse($complaint->attachments as $attachment)

                <div class="preview-row">

                    <span class="preview-icon icon-blue">

                        <i class="bi {{
                            str_starts_with(
                                $attachment->mime_type,
                                'image/'
                            )
                            ? 'bi-file-earmark-image'
                            : 'bi-file-earmark-pdf'
                        }}"></i>

                    </span>

                    <div class="flex-grow-1 text-break">

                        <div class="fw-semibold">

                            {{ $attachment->original_name }}

                        </div>

                        <div class="small portal-muted">

                            {{ $attachment->formattedSize() }}

                        </div>

                    </div>

                    <a
                        href="{{ route(
                            'attachments.download',
                            $attachment
                        ) }}"
                        class="btn btn-sm btn-portal-outline"
                        title="Download attachment">

                        <i class="bi bi-download"></i>

                        <span class="d-none d-sm-inline ms-1">
                            Download
                        </span>

                    </a>

                </div>

            @empty

                <p class="portal-muted mb-0">
                    No supporting files have been uploaded.
                </p>

            @endforelse

        </div>

        <div class="portal-card">

            <h2 class="h5 mb-4">

                <i class="bi bi-chat-square-text
                          text-accent me-2"></i>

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

                            <div class="small portal-muted">

                                {{ $response->created_at->format(
                                    'd M Y, h:i A'
                                ) }}

                            </div>

                        </div>

                    </div>

                    <p class="portal-muted mb-0 text-break"
                       style="white-space: pre-wrap;">{{ $response->message }}</p>

                </article>

            @empty

                <x-empty-state
                    title="No responses yet"
                    message="Administrator responses will appear here when available."
                    icon="bi-chat-square-text" />

            @endforelse

        </div>

    </div>

    <div class="col-xl-4">

        <div class="portal-card mb-4">

            <h2 class="h5 mb-3">
                Current Status
            </h2>

            <x-status-badge
                :status="$complaint->status"
                :withdrawn="$complaint->isWithdrawn()" />

            @php

                $statusDescriptions = [
                    'pending' =>
                        'Your complaint is awaiting administrator review.',

                    'under_review' =>
                        'Your complaint information is being evaluated.',

                    'in_progress' =>
                        'Your complaint is currently being processed.',

                    'resolved' =>
                        'A resolution has been recorded for your complaint.',

                    'rejected' =>
                        'Your complaint has been declined by an administrator.',
                ];

            @endphp

            <p class="portal-muted mt-3 mb-0">

                {{ $complaint->isWithdrawn()
                    ? 'This complaint is no longer active.'
                    : $statusDescriptions[$complaint->status->value] }}

            </p>

        </div>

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