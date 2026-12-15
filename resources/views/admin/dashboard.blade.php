@extends('layouts.dashboard')

@section('title', 'Administrator Dashboard')

@section('content')

<div class="d-flex flex-wrap justify-content-between
            align-items-start gap-3 mb-4">

    <div>
        <span class="eyebrow">Administration Overview</span>

        <h1 class="h2 mb-2">
            Administrator Dashboard
        </h1>

        <p class="portal-muted mb-0">
            Welcome back, {{ auth()->user()->name }}.
            Monitor university complaint activity.
        </p>
    </div>

    <a href="{{ route('admin.complaints.index') }}"
       class="btn btn-portal">

        <i class="bi bi-inbox me-2"></i>
        Manage Complaints

    </a>

</div>

@php
    $cards = [
        [
            'Registered Students',
            $statistics['students'],
            'bi-people',
            'purple',
            $statistics['active_students'] . ' active accounts'
        ],
        [
            'Total Complaints',
            $statistics['total'],
            'bi-inbox',
            'blue',
            'All historical records'
        ],
        [
            'Pending Complaints',
            $statistics['pending'],
            'bi-clock-history',
            'warning',
            'Awaiting review'
        ],
        [
            'Resolved Complaints',
            $statistics['resolved'],
            'bi-check-circle',
            'green',
            'Resolution recorded'
        ],
        [
            'Under Review',
            $statistics['under_review'],
            'bi-search',
            'blue',
            'Being evaluated'
        ],
        [
            'In Progress',
            $statistics['in_progress'],
            'bi-arrow-repeat',
            'purple',
            'Currently being processed'
        ],
        [
            'Rejected',
            $statistics['rejected'],
            'bi-x-circle',
            'danger',
            'Declined complaints'
        ],
        [
            'Withdrawn',
            $statistics['withdrawn'],
            'bi-dash-circle',
            'warning',
            'Withdrawn by students'
        ],
    ];
@endphp

<div class="row g-3 mb-4">

    @foreach($cards as [$label, $value, $icon, $color, $description])

        <div class="col-sm-6 col-xl-3">

            <x-stat-card
                :label="$label"
                :value="$value"
                :icon="$icon"
                :color="$color"
                :description="$description" />

        </div>

    @endforeach

</div>

<div class="row g-4 mb-4">

    <div class="col-xl-7">

        <div class="portal-card h-100">

            <h2 class="h5 mb-1">
                Monthly Complaint Trends
            </h2>

            <p class="portal-muted small mb-4">
                Complaint submissions over the last six calendar months.
            </p>

            <div class="chart-container"
                 style="height: 320px;">

                <canvas id="monthlyTrendChart"
                        role="img"
                        aria-label="Monthly complaint submissions">
                </canvas>

            </div>

            <div class="row g-2 mt-3">

                @foreach($monthlyLabels as $index => $label)

                    <div class="col-6 col-md-4">

                        <div class="d-flex justify-content-between
                                    gap-2 small">

                            <span class="portal-muted">
                                {{ $label }}
                            </span>

                            <strong>
                                {{ $monthlyValues[$index] }}
                            </strong>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

    <div class="col-xl-5">

        <div class="portal-card h-100">

            <h2 class="h5 mb-1">
                Complaints by Category
            </h2>

            <p class="portal-muted small mb-4">
                Distribution across all complaint categories.
            </p>

            @if($statistics['total'] > 0)

                <div class="chart-container"
                     style="height: 320px;">

                    <canvas id="categoryChart"
                            role="img"
                            aria-label="Complaint category distribution">
                    </canvas>

                </div>

                <div class="mt-3">

                    @foreach($categoryLabels as $index => $label)

                        @if($categoryValues[$index] > 0)

                            <div class="d-flex justify-content-between
                                        gap-3 small mb-2">

                                <span class="portal-muted">
                                    {{ $label }}
                                </span>

                                <strong>
                                    {{ $categoryValues[$index] }}
                                </strong>

                            </div>

                        @endif

                    @endforeach

                </div>

            @else

                <x-empty-state
                    title="No complaint records"
                    message="Category statistics will appear when complaints are submitted."
                    icon="bi-pie-chart" />

            @endif

        </div>

    </div>

</div>

<div class="row g-3 mb-4">

    @foreach([
        [
            'admin.complaints.index',
            'Review Complaints',
            'bi-inbox',
            'purple'
        ],
        [
            'admin.categories.index',
            'Manage Categories',
            'bi-tags',
            'blue'
        ],
        [
            'admin.students.index',
            'Manage Students',
            'bi-people',
            'green'
        ]
    ] as [$routeName, $label, $icon, $color])

        <div class="col-md-4">

            <a href="{{ route($routeName) }}"
               class="preview-row h-100">

                <span class="preview-icon icon-{{ $color }}">
                    <i class="bi {{ $icon }}"></i>
                </span>

                <span class="flex-grow-1 fw-semibold text-light">
                    {{ $label }}
                </span>

                <i class="bi bi-chevron-right"></i>

            </a>

        </div>

    @endforeach

</div>

<div class="portal-card">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>

            <h2 class="h5 mb-1">
                Recent Complaints
            </h2>

            <p class="portal-muted small mb-0">
                The five most recently submitted complaints.
            </p>

        </div>

        <a href="{{ route('admin.complaints.index') }}"
           class="btn btn-sm btn-portal-outline">

            View All
            <i class="bi bi-arrow-right ms-1"></i>

        </a>

    </div>

    @include('admin.complaints.table', [
        'complaints' => $recentComplaints,
    ])

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js">
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        if (typeof Chart === 'undefined') {
            return;
        }

        Chart.defaults.color = '#94A3B8';

        const monthlyCanvas = document.getElementById(
            'monthlyTrendChart'
        );

        if (monthlyCanvas) {

            new Chart(monthlyCanvas, {
                type: 'line',

                data: {
                    labels: {{ Illuminate\Support\Js::from($monthlyLabels) }},

                    datasets: [{
                        label: 'Submitted Complaints',

                        data: {{ Illuminate\Support\Js::from($monthlyValues) }},

                        borderColor: '#8B5CF6',
                        backgroundColor: 'rgba(139, 92, 246, .15)',
                        pointBackgroundColor: '#A78BFA',
                        pointBorderColor: '#111827',
                        pointRadius: 5,
                        borderWidth: 3,
                        tension: .3,
                        fill: true
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: false
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,

                            ticks: {
                                precision: 0
                            },

                            grid: {
                                color: 'rgba(148, 163, 184, .10)'
                            }
                        },

                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        const categoryCanvas = document.getElementById(
            'categoryChart'
        );

        if (categoryCanvas) {

            new Chart(categoryCanvas, {
                type: 'doughnut',

                data: {
                    labels: {{ Illuminate\Support\Js::from($categoryLabels) }},

                    datasets: [{
                        data: {{ Illuminate\Support\Js::from($categoryValues) }},

                        backgroundColor: [
                            '#8B5CF6',
                            '#3B82F6',
                            '#10B981',
                            '#F59E0B',
                            '#EF4444',
                            '#06B6D4',
                            '#EC4899',
                            '#84CC16',
                            '#6366F1',
                            '#F97316',
                            '#64748B'
                        ],

                        borderColor: '#111827',
                        borderWidth: 3,
                        hoverOffset: 5
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',

                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
    });
</script>

@endpush