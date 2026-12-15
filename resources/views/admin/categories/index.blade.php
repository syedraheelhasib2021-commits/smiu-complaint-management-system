@extends('layouts.dashboard')

@section('title', 'Manage Categories')

@section('content')

<div class="d-flex flex-wrap justify-content-between
            align-items-start gap-3 mb-4">

    <div>

        <span class="eyebrow">System Configuration</span>

        <h1 class="h2 mb-2">Manage Categories</h1>

        <p class="portal-muted mb-0">
            Organize the categories available for student complaints.
        </p>

    </div>

    <a href="{{ route('admin.categories.create') }}"
       class="btn btn-portal">

        <i class="bi bi-plus-lg me-2"></i>
        Add Category

    </a>

</div>

<div class="portal-card mb-4">

    <form method="GET"
          action="{{ route('admin.categories.index') }}">

        <div class="row g-3 align-items-end">

            <div class="col-md-6">

                <label for="search" class="form-label">
                    Search Categories
                </label>

                <input type="text"
                       name="search"
                       id="search"
                       class="form-control"
                       maxlength="100"
                       value="{{ $filters['search'] ?? '' }}"
                       placeholder="Enter category name">

            </div>

            <div class="col-md-3">

                <label for="status" class="form-label">
                    Status
                </label>

                <select name="status"
                        id="status"
                        class="form-select">

                    <option value="">All Statuses</option>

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

                    <a href="{{ route('admin.categories.index') }}"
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

        <h2 class="h5 mb-0">Complaint Categories</h2>

        <span class="small portal-muted">

            {{ $categories->total() }} category(s)

        </span>

    </div>

    @if($categories->isEmpty())

        <x-empty-state
            title="No categories found"
            message="Create a category or change the current filters."
            icon="bi-tags"
            :action-url="route('admin.categories.create')"
            action-label="Add Category" />

    @else

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>
                        <th scope="col">Category</th>
                        <th scope="col">Complaints</th>
                        <th scope="col">Status</th>
                        <th scope="col">Created</th>
                        <th scope="col">Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($categories as $category)

                        <tr>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <span class="account-avatar">
                                        <i class="bi bi-tag"></i>
                                    </span>

                                    <div>

                                        <div class="fw-semibold">
                                            {{ $category->name }}
                                        </div>

                                        @if($category->description)

                                            <div class="small portal-muted">

                                                {{ Illuminate\Support\Str::limit(
                                                    $category->description,
                                                    65
                                                ) }}

                                            </div>

                                        @endif

                                    </div>

                                </div>

                            </td>

                            <td>
                                {{ $category->complaints_count }}
                            </td>

                            <td>

                                <span class="badge {{ $category->is_active
                                    ? 'status-resolved'
                                    : 'status-rejected' }}">

                                    {{ $category->is_active
                                        ? 'Active'
                                        : 'Inactive' }}

                                </span>

                            </td>

                            <td class="small portal-muted text-nowrap">

                                {{ $category->created_at->format('d M Y') }}

                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a href="{{ route(
                                        'admin.categories.edit',
                                        $category
                                    ) }}"
                                       class="btn btn-sm btn-portal-outline">

                                        <i class="bi bi-pencil me-1"></i>
                                        Edit

                                    </a>

                                    <form method="POST"
                                          action="{{ route(
                                              'admin.categories.status',
                                              $category
                                          ) }}"
                                          data-confirm="{{ $category->is_active
                                              ? 'Deactivate this category? Existing complaints will be preserved.'
                                              : 'Activate this complaint category?' }}">

                                        @csrf

                                        @method('PATCH')

                                        <input type="hidden"
                                               name="is_active"
                                               value="{{ $category->is_active ? 0 : 1 }}">

                                        <button type="submit"
                                                class="btn btn-sm {{ $category->is_active
                                                    ? 'btn-outline-danger'
                                                    : 'btn-outline-success' }}">

                                            {{ $category->is_active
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

        @if($categories->hasPages())

            <div class="mt-4">
                {{ $categories->links() }}
            </div>

        @endif

    @endif

</div>

@endsection