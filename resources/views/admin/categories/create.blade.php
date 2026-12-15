@extends('layouts.dashboard')

@section('title', 'Add Category')

@section('content')

<div class="mb-4">

    <a href="{{ route('admin.categories.index') }}"
       class="small d-inline-block mb-3">

        <i class="bi bi-arrow-left me-1"></i>
        Back to Categories

    </a>

    <span class="eyebrow d-block">System Configuration</span>

    <h1 class="h2 mb-2">Add Complaint Category</h1>

    <p class="portal-muted mb-0">
        Create a new category for student complaint submissions.
    </p>

</div>

<div class="row">

    <div class="col-xl-8">

        <div class="portal-card">

            <h2 class="h5 mb-4">

                <i class="bi bi-tag text-accent me-2"></i>
                Category Information

            </h2>

            <form method="POST"
                  action="{{ route('admin.categories.store') }}">

                @csrf

                @include('admin.categories.form', [
                    'buttonLabel' => 'Create Category',
                ])

            </form>

        </div>

    </div>

</div>

@endsection