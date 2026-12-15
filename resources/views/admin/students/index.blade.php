@extends('layouts.dashboard')

@section('title', 'Manage Students')

@section('content')

<div class="mb-4">

    <span class="eyebrow">User Management</span>

    <h1 class="h2 mb-2">Manage Students</h1>

    <p class="portal-muted mb-0">
        Review registered student accounts and manage their portal access.
    </p>

</div>

<div class="portal-card mb-4">

    <form method="GET"
          action="{{ route('admin.students.index') }}">

        <div class="row g-3 align-items-end">

            <div class="col-md-6">

                <label for="search" class="form-label">
                    Search Students
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                           name="search"
                           id="search"
                           class="form-control"
                           maxlength="100"
                           value="{{ $filters['search'] ?? '' }}"
                           placeholder="Name, student ID or department">

                </div>

            </div>

            <div class="col-md-3">

                <label for="status" class="form-label">
                    Account Status
                </label>

                <select name="status"
                        id="status"
                        class="form-select">

                    <option value="">All Accounts</option>

                    <option value="active"
                        @selected(($filters['status'] ?? '') === 'active')>

                        Active

                    </option>

                    <option value="inactive"
                        @selected(($filters['status'] ?? '') === 'inactive')>

                        Inactive

                    </option>

                </select>

            </div>

            <div class="col-md-3">

                <div class="d-flex gap-2">

                    <button type="submit"
                            class="btn btn-portal">

                        Filter

                    </button>

                    <a href="{{ route('admin.students.index') }}"
                       class="btn btn-portal-outline">

                        Reset

                    </a>

                </div>

            </div>

        </div>

    </form>

</div>

<div class="portal-card">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center mb-4">

        <h2 class="h5 mb-0">Registered Students</h2>

        <span class="portal-muted small">

            {{ $students->total() }} student(s)

        </span>

    </div>

    @if($students->isEmpty())

        <x-empty-state
            title="No students found"
            message="There are no student accounts matching these filters."
            icon="bi-people" />

    @else

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>
                        <th scope="col">Student</th>
                        <th scope="col">Student ID</th>
                        <th scope="col">Department</th>
                        <th scope="col">Complaints</th>
                        <th scope="col">Status</th>
                        <th scope="col">Registered</th>
                        <th scope="col">Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($students as $student)

                        <tr>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <span class="account-avatar">

                                        {{ mb_strtoupper(
                                            mb_substr($student->name, 0, 1)
                                        ) }}

                                    </span>

                                    <div>

                                        <div class="fw-semibold">
                                            {{ $student->name }}
                                        </div>

                                        <div class="small portal-muted">
                                            {{ $student->email }}
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td class="small">
                                {{ $student->student_id }}
                            </td>

                            <td class="small portal-muted">
                                {{ $student->department }}
                            </td>

                            <td>
                                {{ $student->complaints_count }}
                            </td>

                            <td>

                                <span class="badge {{ $student->isActive()
                                    ? 'status-resolved'
                                    : 'status-rejected' }}">

                                    {{ $student->isActive()
                                        ? 'Active'
                                        : 'Inactive' }}

                                </span>

                            </td>

                            <td class="small portal-muted text-nowrap">

                                {{ $student->created_at->format('d M Y') }}

                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a href="{{ route(
                                        'admin.students.show',
                                        $student
                                    ) }}"
                                       class="btn btn-sm btn-portal-outline">

                                        <i class="bi bi-eye me-1"></i>
                                        View

                                    </a>

                                    <form method="POST"
                                          action="{{ route(
                                              'admin.students.status',
                                              $student
                                          ) }}"
                                          data-confirm="{{ $student->isActive()
                                              ? 'Deactivate this student account? The student will lose portal access.'
                                              : 'Reactivate this student account?' }}">

                                        @csrf

                                        @method('PATCH')

                                        <input type="hidden"
                                               name="is_active"
                                               value="{{ $student->isActive() ? 0 : 1 }}">

                                        <button type="submit"
                                                class="btn btn-sm {{ $student->isActive()
                                                    ? 'btn-outline-danger'
                                                    : 'btn-outline-success' }}">

                                            {{ $student->isActive()
                                                ? 'Deactivate'
                                                : 'Activate' }}

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        @if($students->hasPages())

            <div class="mt-4">
                {{ $students->links() }}
            </div>

        @endif

    @endif

</div>

@endsection