<div class="portal-card mb-4 no-print">

    <div class="d-flex align-items-center gap-3 mb-4">

        <span class="feature-icon icon-purple">

            <i class="bi bi-funnel"></i>

        </span>

        <div>

            <h2 class="h5 mb-1">
                Report Filters
            </h2>

            <p class="portal-muted small mb-0">
                Customize the complaint records included
                in your report.
            </p>

        </div>

    </div>

    <form method="GET"
          action="{{ route('admin.reports.index') }}">

        <div class="row g-3">

            <div class="col-sm-6 col-xl-3">

                <label for="from_date"
                       class="form-label">

                    From Date

                </label>

                <input
                    type="date"
                    name="from_date"
                    id="from_date"
                    class="form-control @error('from_date') is-invalid @enderror"
                    value="{{ $filters['from_date'] ?? '' }}">

                @error('from_date')

                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>

                @enderror

            </div>

            <div class="col-sm-6 col-xl-3">

                <label for="to_date"
                       class="form-label">

                    To Date

                </label>

                <input
                    type="date"
                    name="to_date"
                    id="to_date"
                    class="form-control @error('to_date') is-invalid @enderror"
                    value="{{ $filters['to_date'] ?? '' }}">

                @error('to_date')

                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>

                @enderror

            </div>

            <div class="col-sm-6 col-xl-3">

                <label for="category_id"
                       class="form-label">

                    Complaint Category

                </label>

                <select
                    name="category_id"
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

            <div class="col-sm-6 col-xl-3">

                <label for="status"
                       class="form-label">

                    Complaint Status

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

            <div class="col-md-4">

                <label for="priority"
                       class="form-label">

                    Complaint Priority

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

            <div class="col-md-8">

                <label for="search"
                       class="form-label">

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
                        value="{{ $filters['search'] ?? '' }}"
                        maxlength="100"
                        placeholder="Search by complaint title, category or tracking ID">

                </div>

            </div>

            <div class="col-12">

                <div class="d-flex flex-wrap gap-2 mt-2">

                    <button type="submit"
                            class="btn btn-portal">

                        <i class="bi bi-funnel me-2"></i>
                        Apply Filters

                    </button>

                    <a
                        href="{{ route('admin.reports.index') }}"
                        class="btn btn-portal-outline">

                        <i class="bi bi-arrow-counterclockwise me-2"></i>
                        Reset Filters

                    </a>

                </div>

            </div>

        </div>

    </form>

    <div class="form-text mt-3">

        <i class="bi bi-info-circle me-1"></i>

        Leave both date fields empty to include complaints
        from all dates.

    </div>

</div>