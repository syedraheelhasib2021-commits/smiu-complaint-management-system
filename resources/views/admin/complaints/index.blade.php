@extends('layouts.dashboard')

@section('title', 'All Complaints')

@section('content')

<div class="mb-4">

    <span class="eyebrow">Complaint Management</span>

    <h1 class="h2 mb-2">All Complaints</h1>

    <p class="portal-muted mb-0">
        Review and manage complaints submitted by registered students.
    </p>

</div>

<div class="portal-card mb-4">

    <form method="GET"
          action="{{ route('admin.complaints.index') }}">

        @if(!empty($filters['student_id']))

            <input type="hidden"
                   name="student_id"
                   value="{{ $filters['student_id'] }}">

            <div class="alert alert-info">

                Showing complaints for a selected student.

                <a href="{{ route('admin.complaints.index') }}"
                   class="alert-link">

                    View all students

                </a>

            </div>

        @endif

        <div class="row g-3 align-items-end">

            <div class="col-lg-4">

                <label for="search" class="form-label">
                    Search Complaints
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                           id="search"
                           name="search"
                           class="form-control"
                           maxlength="100"
                           value="{{ $filters['search'] ?? '' }}"
                           placeholder="Title, student or tracking ID">

                </div>

            </div>

            <div class="col-sm-6 col-lg-3">

                <label for="status" class="form-label">
                    Status
                </label>

                <select name="status"
                        id="status"
                        class="form-select">

                    <option value="">All Statuses</option>

                    @foreach(App\Enums\ComplaintStatus::cases() as $status)

                        <option
                            value="{{ $status->value }}"
                            @selected(
                                ($filters['status'] ?? '')
                                === $status->value
                            )>

                            {{ $status->label() }}

                        </option>

                    @endforeach

                    <option value="withdrawn"
                        @selected(
                            ($filters['status'] ?? '')
                            === 'withdrawn'
                        )>

                        Withdrawn

                    </option>

                </select>

            </div>

            <div class="col-sm-6 col-lg-2">

                <label for="priority" class="form-label">
                    Priority
                </label>

                <select name="priority"
                        id="priority"
                        class="form-select">

                    <option value="">All Priorities</option>

                    @foreach(App\Enums\ComplaintPriority::cases() as $priority)

                        <option
                            value="{{ $priority->value }}"
                            @selected(
                                ($filters['priority'] ?? '')
                                === $priority->value
                            )>

                            {{ $priority->label() }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-lg-3">

                <label for="category_id" class="form-label">
                    Category
                </label>

                <select name="category_id"
                        id="category_id"
                        class="form-select">

                    <option value="">All Categories</option>

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            @selected(
                                (string) ($filters['category_id'] ?? '')
                                === (string) $category->id
                            )>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-12">

                <div class="d-flex flex-wrap gap-2">

                    <button type="submit"
                            class="btn btn-portal">

                        <i class="bi bi-funnel me-2"></i>
                        Apply Filters

                    </button>

                    <a href="{{ route('admin.complaints.index') }}"
                       class="btn btn-portal-outline">

                        Reset

                    </a>

                </div>

            </div>

        </div>

    </form>

</div>

<div class="portal-card">

    <div class="d-flex justify-content-between
                align-items-center gap-3 mb-4">

        <h2 class="h5 mb-0">Complaint Records</h2>

        <span class="portal-muted small">

            {{ $complaints->total() }} record(s)

        </span>

    </div>

    @include('admin.complaints.table')

    @if($complaints->hasPages())

        <div class="mt-4">
            {{ $complaints->links() }}
        </div>

    @endif

</div>

@endsection