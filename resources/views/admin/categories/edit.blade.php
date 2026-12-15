@extends('layouts.dashboard')

@section('title', 'Edit Category')

@section('content')

<div class="mb-4">

    <a href="{{ route('admin.categories.index') }}"
       class="small d-inline-block mb-3">

        <i class="bi bi-arrow-left me-1"></i>
        Back to Categories

    </a>

    <span class="eyebrow d-block">System Configuration</span>

    <h1 class="h2 mb-2">Edit Complaint Category</h1>

    <p class="portal-muted mb-0">
        Update category information while preserving associated complaints.
    </p>

</div>

<div class="row">

    <div class="col-xl-8">

        <div class="portal-card">

            <div class="d-flex justify-content-between
                        align-items-center mb-4">

                <h2 class="h5 mb-0">
                    Category Information
                </h2>

                <span class="badge {{ $category->is_active
                    ? 'status-resolved'
                    : 'status-rejected' }}">

                    {{ $category->is_active
                        ? 'Active'
                        : 'Inactive' }}

                </span>

            </div>

            <form method="POST"
                  action="{{ route(
                      'admin.categories.update',
                      $category
                  ) }}">

                @csrf

                @method('PATCH')

                @include('admin.categories.form', [
                    'buttonLabel' => 'Save Changes',
                ])

            </form>

        </div>

    </div>

</div>

@endsection