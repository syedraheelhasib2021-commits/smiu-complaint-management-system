@extends('layouts.dashboard')

@section('title', 'My Complaints')

@section('content')

<div class="d-flex flex-wrap justify-content-between
            align-items-start gap-3 mb-4">

    <div>

        <span class="eyebrow">Complaint Management</span>

        <h1 class="h2 mb-2">
            My Complaints
        </h1>

        <p class="portal-muted mb-0">
            Review, search and manage your submitted complaints.
        </p>

    </div>

    <a href="{{ route('student.complaints.create') }}"
       class="btn btn-portal">

        <i class="bi bi-plus-lg me-2"></i>
        New Complaint

    </a>

</div>

<div class="portal-card mb-4">

    <form method="GET"
          action="{{ route('student.complaints.index') }}">

        <div class="row g-3 align-items-end">

            <div class="col-lg-4">

                <label for="search" class="form-label">
                    Search Complaints
                </label>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="bi bi-search"></i>

                    </span>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        placeholder="Title or tracking ID"
                        value="{{ $filters['search'] ?? '' }}"
                        maxlength="100">

                </div>

            </div>

            <div class="col-sm-6 col-lg-3">

                <label for="status" class="form-label">
                    Status
                </label>

                <select name="status"
                        id="status"
                        class="form-select">

                    <option value="">
                        All Statuses
                    </option>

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

                    <option
                        value="withdrawn"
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

                    <option value="">
                        All Priorities
                    </option>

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

                    <option value="">
                        All Categories
                    </option>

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

                    <a href="{{ route('student.complaints.index') }}"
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
                align-items-center mb-4">

        <h2 class="h5 mb-0">
            Complaint Records
        </h2>

        <span class="small portal-muted">

            {{ $complaints->total() }} record(s)

        </span>

    </div>

    @include('student.complaints.table')

    @if($complaints->hasPages())

        <div class="mt-4">

            {{ $complaints->links() }}

        </div>

    @endif

</div>

@endsection