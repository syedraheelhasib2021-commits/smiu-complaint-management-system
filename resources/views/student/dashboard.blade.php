@extends('layouts.dashboard')

@section('title', 'Student Dashboard')

@section('content')

<div class="d-flex flex-wrap justify-content-between
            align-items-start gap-3 mb-4">

    <div>

        <span class="eyebrow">Student Dashboard</span>

        <h1 class="h2 mb-2">
            Welcome back, {{ $user->name }}
        </h1>

        <p class="portal-muted mb-0">
            Submit, manage and monitor your university complaints.
        </p>

    </div>

    <a href="{{ route('student.complaints.create') }}"
       class="btn btn-portal">

        <i class="bi bi-plus-lg me-2"></i>
        Submit Complaint

    </a>

</div>

<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl-3">

        <x-stat-card
            label="Total Complaints"
            :value="$statistics['total']"
            icon="bi-inbox"
            color="purple"
            description="All submitted records" />

    </div>

    <div class="col-sm-6 col-xl-3">

        <x-stat-card
            label="Pending Complaints"
            :value="$statistics['pending']"
            icon="bi-clock-history"
            color="warning"
            description="Awaiting review" />

    </div>

    <div class="col-sm-6 col-xl-3">

        <x-stat-card
            label="In Progress"
            :value="$statistics['in_progress']"
            icon="bi-arrow-repeat"
            color="blue"
            description="Currently being processed" />

    </div>

    <div class="col-sm-6 col-xl-3">

        <x-stat-card
            label="Resolved Complaints"
            :value="$statistics['resolved']"
            icon="bi-check-circle"
            color="green"
            description="Successfully resolved" />

    </div>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">

        <x-stat-card
            label="Under Review"
            :value="$statistics['under_review']"
            icon="bi-search"
            color="blue" />

    </div>

    <div class="col-md-4">

        <x-stat-card
            label="Rejected"
            :value="$statistics['rejected']"
            icon="bi-x-circle"
            color="danger" />

    </div>

    <div class="col-md-4">

        <x-stat-card
            label="Withdrawn"
            :value="$statistics['withdrawn']"
            icon="bi-dash-circle"
            color="warning" />

    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-xl-7">

        <div class="portal-card h-100">

            <h2 class="h5 mb-1">
                Complaint Status Overview
            </h2>

            <p class="portal-muted small mb-4">
                Distribution of your submitted complaints.
            </p>

            @if($statistics['total'] > 0)

                <div class="chart-container"
                     style="height: 290px;">

                    <canvas
                        id="complaintStatusChart"
                        role="img"
                        aria-label="Complaint status distribution">
                    </canvas>

                </div>

                <div class="row g-2 mt-3">

                    @foreach($chartLabels as $index => $label)

                        <div class="col-6 col-md-4">

                            <div class="d-flex justify-content-between
                                        gap-2 small">

                                <span class="portal-muted">
                                    {{ $label }}
                                </span>

                                <strong>
                                    {{ $chartValues[$index] }}
                                </strong>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <x-empty-state
                    title="No complaints yet"
                    message="Your complaint statistics will appear here after your first submission."
                    icon="bi-pie-chart" />

            @endif

        </div>

    </div>

    <div class="col-xl-5">

        <div class="portal-card h-100">

            <h2 class="h5 mb-1">Quick Actions</h2>

            <p class="portal-muted small mb-4">
                Access commonly used student features.
            </p>

            @php
                $quickActions = [
                    [
                        'student.complaints.create',
                        'Submit a New Complaint',
                        'Report a university-related issue.',
                        'bi-file-earmark-plus',
                        'purple',
                    ],
                    [
                        'student.complaints.index',
                        'View My Complaints',
                        'Review and manage your complaint records.',
                        'bi-folder2-open',
                        'blue',
                    ],
                    [
                        'student.complaints.track',
                        'Track a Complaint',
                        'Find a complaint by its tracking ID.',
                        'bi-search',
                        'green',
                    ],
                    [
                        'profile.edit',
                        'Profile Settings',
                        'Manage your personal information.',
                        'bi-person-gear',
                        'purple',
                    ],
                ];
            @endphp

            @foreach($quickActions as [$routeName, $title, $description, $icon, $color])

                <a href="{{ route($routeName) }}"
                   class="preview-row text-decoration-none">

                    <span class="preview-icon icon-{{ $color }}">

                        <i class="bi {{ $icon }}"></i>

                    </span>

                    <div class="flex-grow-1">

                        <div class="text-light fw-semibold">
                            {{ $title }}
                        </div>

                        <div class="small portal-muted">
                            {{ $description }}
                        </div>

                    </div>

                    <i class="bi bi-chevron-right"></i>

                </a>

            @endforeach

        </div>

    </div>

</div>

<div class="portal-card">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>

            <h2 class="h5 mb-1">
                Recent Complaints
            </h2>

            <p class="portal-muted small mb-0">
                Your five most recent complaint records.
            </p>

        </div>

        <a href="{{ route('student.complaints.index') }}"
           class="btn btn-sm btn-portal-outline">

            View All
            <i class="bi bi-arrow-right ms-1"></i>

        </a>

    </div>

    @include('student.complaints.table', [
        'complaints' => $recentComplaints,
    ])

</div>

@endsection

@push('scripts')

@if($statistics['total'] > 0)

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js">
</script>

<script>
    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const canvas = document.getElementById(
                'complaintStatusChart'
            );

            if (!canvas || typeof Chart === 'undefined') {
                return;
            }

            new Chart(canvas, {
                type: 'doughnut',

                data: {
                    labels: @json($chartLabels),

                    datasets: [{
                        data: @json($chartValues),

                        backgroundColor: [
                            '#F59E0B',
                            '#3B82F6',
                            '#8B5CF6',
                            '#10B981',
                            '#EF4444',
                            '#64748B'
                        ],

                        borderColor: '#111827',
                        borderWidth: 3,
                        hoverOffset: 6
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',

                    plugins: {
                        legend: {
                            position: 'bottom',

                            labels: {
                                color: '#CBD5E1',
                                padding: 16,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });
        }
    );
</script>

@endif

@endpush+