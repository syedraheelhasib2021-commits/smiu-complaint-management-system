@if($complaints->isEmpty())

    <x-empty-state
        title="No complaints found"
        message="There are no complaint records matching this view."
        icon="bi-inbox" />

@else

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>
                    <th scope="col">Tracking ID</th>
                    <th scope="col">Student</th>
                    <th scope="col">Complaint</th>
                    <th scope="col">Category</th>
                    <th scope="col">Priority</th>
                    <th scope="col">Status</th>
                    <th scope="col">Submitted</th>
                    <th scope="col">Action</th>
                </tr>

            </thead>

            <tbody>

                @foreach($complaints as $complaint)

                    <tr>

                        <td class="text-accent small fw-semibold">

                            {{ $complaint->tracking_id }}

                        </td>

                        <td class="small">

                            {{ $complaint->student_name
                                ?? $student->name
                                ?? 'Student' }}

                        </td>

                        <td>

                            <a href="{{ route(
                                'admin.complaints.show',
                                $complaint
                            ) }}"
                               class="text-light fw-semibold">

                                {{ Illuminate\Support\Str::limit(
                                    $complaint->title,
                                    45
                                ) }}

                            </a>

                        </td>

                        <td class="small portal-muted">

                            {{ $complaint->category->name }}

                        </td>

                        <td>

                            <x-priority-badge
                                :priority="$complaint->priority" />

                        </td>

                        <td>

                            <x-status-badge
                                :status="$complaint->status"
                                :withdrawn="$complaint->isWithdrawn()" />

                        </td>

                        <td class="small portal-muted text-nowrap">

                            {{ $complaint->created_at->format('d M Y') }}

                        </td>

                        <td>

                            <a href="{{ route(
                                'admin.complaints.show',
                                $complaint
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