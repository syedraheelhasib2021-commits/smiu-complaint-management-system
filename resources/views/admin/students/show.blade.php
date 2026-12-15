@extends('layouts.dashboard')

@section('title', 'Student Profile')

@section('content')

<div class="mb-4">

    <a href="{{ route('admin.students.index') }}"
       class="small d-inline-block mb-3">

        <i class="bi bi-arrow-left me-1"></i>
        Back to Manage Students

    </a>

    <span class="eyebrow d-block">Student Account</span>

    <h1 class="h2 mb-2">
        {{ $student->name }}
    </h1>

    <p class="portal-muted mb-0">

        Student ID: {{ $student->student_id }}

    </p>

</div>

<div class="row g-4 mb-4">

    <div class="col-xl-4">

        <div class="portal-card text-center h-100">

            <span class="account-avatar mx-auto mb-3"
                  style="width: 85px; height: 85px; font-size: 35px;">

                {{ mb_strtoupper(
                    mb_substr($student->name, 0, 1)
                ) }}

            </span>

            <h2 class="h4 text-break">
                {{ $student->name }}
            </h2>

            <p class="portal-muted text-break">
                {{ $student->email }}
            </p>

            <span class="badge {{ $student->isActive()
                ? 'status-resolved'
                : 'status-rejected' }}">

                {{ $student->isActive()
                    ? 'Active Account'
                    : 'Inactive Account' }}

            </span>

            <hr class="my-4">

            <div class="stat-value">
                {{ $student->complaints_count }}
            </div>

            <p class="portal-muted">
                Total submitted complaints
            </p>

            <form method="POST"
                  action="{{ route(
                      'admin.students.status',
                      $student
                  ) }}"
                  data-confirm="{{ $student->isActive()
                      ? 'Deactivate this student account?'
                      : 'Activate this student account?' }}">

                @csrf

                @method('PATCH')

                <input type="hidden"
                       name="is_active"
                       value="{{ $student->isActive() ? 0 : 1 }}">

                <button type="submit"
                        class="btn w-100 {{ $student->isActive()
                            ? 'btn-outline-danger'
                            : 'btn-outline-success' }}">

                    <i class="bi bi-person-check me-2"></i>

                    {{ $student->isActive()
                        ? 'Deactivate Account'
                        : 'Activate Account' }}

                </button>

            </form>

        </div>

    </div>

    <div class="col-xl-8">

        <div class="portal-card h-100">

            <h2 class="h5 mb-4">

                <i class="bi bi-person-vcard text-accent me-2"></i>
                Personal Information

            </h2>

            <div class="table-responsive">

                <table class="table align-middle">

                    <tbody>

                        <tr>
                            <th scope="row">Full Name</th>
                            <td>{{ $student->name }}</td>
                        </tr>

                        <tr>
                            <th scope="row">Student ID</th>
                            <td>{{ $student->student_id }}</td>
                        </tr>

                        <tr>
                            <th scope="row">Email Address</th>
                            <td>{{ $student->email }}</td>
                        </tr>

                        <tr>
                            <th scope="row">Department</th>
                            <td>{{ $student->department }}</td>
                        </tr>

                        <tr>
                            <th scope="row">Phone Number</th>
                            <td>{{ $student->phone ?? 'Not provided' }}</td>
                        </tr>

                        <tr>
                            <th scope="row">Registered On</th>

                            <td>

                                {{ $student->created_at->format(
                                    'd M Y, h:i A'
                                ) }}

                            </td>
                        </tr>

                        <tr>

                            <th scope="row">Account Status</th>

                            <td>

                                <span class="badge {{ $student->isActive()
                                    ? 'status-resolved'
                                    : 'status-rejected' }}">

                                    {{ $student->isActive()
                                        ? 'Active'
                                        : 'Inactive' }}

                                </span>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<div class="portal-card">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>

            <h2 class="h5 mb-1">Student Complaints</h2>

            <p class="portal-muted small mb-0">
                Complaint records belonging to this student.
            </p>

        </div>

        <a href="{{ route('admin.complaints.index', [
            'student_id' => $student->id
        ]) }}"
           class="btn btn-sm btn-portal-outline">

            Filter in All Complaints
            <i class="bi bi-arrow-right ms-1"></i>

        </a>

    </div>

    @include('admin.complaints.table')

    @if($complaints->hasPages())

        <div class="mt-4">
            {{ $complaints->links() }}
        </div>

    @endif

</div>

@endsection