@php
    $category = $category ?? null;
@endphp

<div class="mb-4">

    <label for="name" class="form-label">
        Category Name *
    </label>

    <input type="text"
           name="name"
           id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $category?->name) }}"
           placeholder="Example: Student Support Issues"
           minlength="3"
           maxlength="100"
           required>

    @error('name')

        <div class="invalid-feedback">
            {{ $message }}
        </div>

    @enderror

</div>

@if($hasDescription)

    <div class="mb-4">

        <label for="description" class="form-label">
            Category Description
        </label>

        <textarea
            name="description"
            id="description"
            class="form-control @error('description') is-invalid @enderror"
            rows="4"
            maxlength="255"
            placeholder="Explain which complaints belong to this category...">{{ old('description', $category?->description) }}</textarea>

        @error('description')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

        <div class="form-text">
            Optional. Maximum 255 characters.
        </div>

    </div>

@endif

<div class="alert alert-info mb-4">

    <i class="bi bi-info-circle me-2"></i>

    Categories organize student complaints. Deactivating
    a category prevents new submissions under that category
    without removing existing complaint records.

</div>

<div class="d-flex flex-wrap gap-2">

    <button type="submit"
            class="btn btn-portal">

        <i class="bi bi-check2-circle me-2"></i>
        {{ $buttonLabel }}

    </button>

    <a href="{{ route('admin.categories.index') }}"
       class="btn btn-portal-outline">

        Cancel

    </a>

</div>