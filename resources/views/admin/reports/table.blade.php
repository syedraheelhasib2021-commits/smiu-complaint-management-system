@if($complaints->isEmpty())

    <x-empty-state
        title="No matching complaints"
        message="No complaint records match the selected report filters."
        icon="bi-file-earmark-bar-graph" />

@else

    <div class="table-responsive">

        <table class="table table-hover align-middle report-table">

            <thead>

                <tr>

                    <th scope="col">Tracking ID</th>

                    <th scope="col">Complaint Title</th>

                    <th scope="col">Category</th>

                    <th scope="col">Priority</th>

                    <th scope="col">Status</th>

                    <th scope="col">Submitted</th>

                    <th scope="col" class="no-print">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($complaints as $complaint)

                    <tr>

                        <td class="text-accent small fw-semibold">

                            {{ $complaint->tracking_id }}

                        </td>

                        <td>

                            <span class="fw-semibold text-break">

                                {{ Illuminate\Support\Str::limit(
                                    $complaint->title,
                                    60
                                ) }}

                            </span>

                        </td>

                        <td class="portal-muted small">

                            {{ $complaint->category_name
                                ?? 'Unknown Category' }}

                        </td>

                        <td>

                            <x-priority-badge
                                :priority="$complaint->priority" />

                        </td>

                        <td>

                            <x-status-badge
                                :status="$complaint->status"
                                :withdrawn="$complaint->withdrawn_at !== null" />

                        </td>

                        <td class="portal-muted small text-nowrap">

                            {{ Carbon\Carbon::parse(
                                $complaint->created_at
                            )->format('d M Y') }}

                        </td>

                        <td class="no-print">

                            <a
                                href="{{ route(
                                    'admin.complaints.show',
                                    $complaint->id
                                ) }}"
                                class="btn btn-sm btn-portal-outline">

                                <i class="bi bi-eye me-1"></i>
                                Review

                            </a>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

@endif