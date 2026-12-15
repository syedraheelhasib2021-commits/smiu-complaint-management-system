@php

    $complaint = $complaint ?? null;

    $existingAttachments = $complaint
        ? $complaint->attachments->count()
        : 0;

    $remainingAttachments = max(
        0,
        5 - $existingAttachments
    );

@endphp

<div class="row g-4">

    <div class="col-md-6">

        <label for="category_id" class="form-label">
            Complaint Category *
        </label>

        <select
            name="category_id"
            id="category_id"
            class="form-select @error('category_id') is-invalid @enderror"
            required>

            <option value="">
                Select a category
            </option>

            @foreach($categories as $category)

                <option
                    value="{{ $category->id }}"
                    @selected(
                        (string) old(
                            'category_id',
                            $complaint?->category_id
                        )
                        === (string) $category->id
                    )>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>

        @error('category_id')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

        @if($categories->isEmpty())

            <div class="form-text text-warning">
                No active categories are currently available.
            </div>

        @endif

    </div>

    <div class="col-md-6">

        <label for="priority" class="form-label">
            Complaint Priority *
        </label>

        <select
            name="priority"
            id="priority"
            class="form-select @error('priority') is-invalid @enderror"
            required>

            @foreach(App\Enums\ComplaintPriority::cases() as $priority)

                <option
                    value="{{ $priority->value }}"
                    @selected(
                        old(
                            'priority',
                            $complaint?->priority?->value
                            ?? 'medium'
                        )
                        === $priority->value
                    )>

                    {{ $priority->label() }}

                </option>

            @endforeach

        </select>

        @error('priority')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

        <div class="form-text">
            Select a priority appropriate to the reported issue.
        </div>

    </div>

    <div class="col-12">

        <label for="title" class="form-label">
            Complaint Title *
        </label>

        <input
            type="text"
            name="title"
            id="title"
            class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $complaint?->title) }}"
            placeholder="Enter a short and clear complaint title"
            minlength="5"
            maxlength="200"
            required>

        @error('title')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-12">

        <label for="description" class="form-label">
            Complaint Description *
        </label>

        <textarea
            name="description"
            id="description"
            class="form-control @error('description') is-invalid @enderror"
            rows="6"
            minlength="20"
            maxlength="5000"
            placeholder="Explain the issue and provide relevant information..."
            required>{{ old('description', $complaint?->description) }}</textarea>

        @error('description')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

        <div class="d-flex justify-content-between gap-2 mt-2">

            <span class="form-text">
                Minimum 20 characters.
            </span>

            <span class="form-text"
                  id="descriptionCounter">

                0 / 5000

            </span>

        </div>

    </div>

    <div class="col-12">

        <label for="attachments" class="form-label">
            Supporting Attachments (Optional)
        </label>

        @if($remainingAttachments > 0)

            <input
                type="file"
                name="attachments[]"
                id="attachments"
                class="form-control"
                accept=".jpg,.jpeg,.png,.pdf"
                data-max-files="{{ $remainingAttachments }}"
                multiple>

            <div class="form-text">

                JPG, JPEG, PNG or PDF.
                Maximum 5 MB per file.

                You can add {{ $remainingAttachments }}
                more attachment(s).

            </div>

            <div id="attachmentFeedback"
                 class="small text-danger mt-2"
                 aria-live="polite">
            </div>

        @else

            <div class="alert alert-secondary mb-0">

                This complaint already contains the maximum
                of five attachments.

            </div>

        @endif

        @error('attachments')

            <div class="small text-danger mt-2">
                {{ $message }}
            </div>

        @enderror

        @foreach($errors->get('attachments.*') as $messages)

            @foreach($messages as $message)

                <div class="small text-danger mt-2">
                    {{ $message }}
                </div>

            @endforeach

        @endforeach

    </div>

    @if($complaint && $existingAttachments > 0)

        <div class="col-12">

            <h3 class="h6 mb-3">
                Existing Attachments
            </h3>

            @foreach($complaint->attachments as $attachment)

                <div class="preview-row">

                    <span class="preview-icon icon-blue">

                        <i class="bi bi-file-earmark"></i>

                    </span>

                    <div class="flex-grow-1 text-break">

                        <div class="fw-semibold small">
                            {{ $attachment->original_name }}
                        </div>

                        <div class="portal-muted small">
                            {{ $attachment->formattedSize() }}
                        </div>

                    </div>

                    <a
                        href="{{ route(
                            'attachments.download',
                            $attachment
                        ) }}"
                        class="btn btn-sm btn-outline-secondary"
                        aria-label="Download {{ $attachment->original_name }}">

                        <i class="bi bi-download"></i>

                    </a>

                </div>

            @endforeach

        </div>

    @endif

    <div class="col-12">

        <div class="alert alert-info mb-0">

            <i class="bi bi-info-circle me-2"></i>

            Provide accurate information. Do not upload
            real confidential university documents into
            this academic demonstration.

        </div>

    </div>

    <div class="col-12">

        <div class="d-flex flex-wrap gap-3">

            <button
                type="submit"
                class="btn btn-portal"
                @disabled($categories->isEmpty())>

                <i class="bi bi-check2-circle me-2"></i>

                {{ $buttonLabel }}

            </button>

            <a href="{{ $cancelUrl }}"
               class="btn btn-portal-outline">

                Cancel

            </a>

        </div>

    </div>

</div>

@push('scripts')

<script>
    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const description = document.getElementById(
                'description'
            );

            const counter = document.getElementById(
                'descriptionCounter'
            );

            if (description && counter) {

                function updateCounter() {

                    counter.textContent =
                        description.value.length
                        + ' / 5000';
                }

                description.addEventListener(
                    'input',
                    updateCounter
                );

                updateCounter();
            }

            const attachments = document.getElementById(
                'attachments'
            );

            const feedback = document.getElementById(
                'attachmentFeedback'
            );

            if (attachments && feedback) {

                attachments.addEventListener(
                    'change',
                    function () {

                        let error = '';

                        const maximum = Number(
                            attachments.dataset.maxFiles
                        );

                        const maxSize = 5 * 1024 * 1024;

                        const allowedExtensions = [
                            'jpg',
                            'jpeg',
                            'png',
                            'pdf'
                        ];

                        if (
                            attachments.files.length > maximum
                        ) {

                            error =
                                'You may select a maximum of '
                                + maximum
                                + ' file(s).';
                        }

                        if (!error) {

                            for (const file of attachments.files) {

                                const extension =
                                    file.name
                                        .split('.')
                                        .pop()
                                        .toLowerCase();

                                if (
                                    !allowedExtensions.includes(
                                        extension
                                    )
                                ) {

                                    error =
                                        'Only JPG, JPEG, PNG and PDF files are allowed.';

                                    break;
                                }

                                if (file.size > maxSize) {

                                    error =
                                        'Each attachment must not exceed 5 MB.';

                                    break;
                                }
                            }
                        }

                        attachments.setCustomValidity(error);

                        feedback.textContent = error;

                        if (error) {
                            attachments.reportValidity();
                        }
                    }
                );
            }
        }
    );
</script>

@endpush