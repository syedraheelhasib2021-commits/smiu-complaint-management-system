@if($complaints->isEmpty())

    <x-empty-state
        title="No complaints found"
        message="There are no complaint records matching the current view."
        icon="bi-folder2-open"
        :action-url="route('student.complaints.create')"
        action-label="Submit Complaint" />

@else

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th scope="col">Tracking ID</th>
                    <th scope="col">Complaint</th>
                    <th scope="col">Category</th>
                    <th scope="col">Priority</th>
                    <th scope="col">Status</th>
                    <th scope="col">Submitted</th>
                    <th scope="col">Actions</th>

                </tr>

            </thead>

            <tbody>

                @foreach($complaints as $complaint)

                    <tr>

                        <td>

                            <span class="text-accent
                                         fw-semibold small">

                                {{ $complaint->tracking_id }}

                            </span>

                        </td>

                        <td>

                            <a
                                href="{{ route(
                                    'student.complaints.show',
                                    $complaint
                                ) }}"
                                class="text-light fw-semibold">

                                {{ \Illuminate\Support\Str::limit(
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

                        <td class="small text-nowrap portal-muted">

                            {{ $complaint->created_at->format(
                                'd M Y'
                            ) }}

                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a
                                    href="{{ route(
                                        'student.complaints.show',
                                        $complaint
                                    ) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="View complaint"
                                    aria-label="View complaint {{ $complaint->tracking_id }}">

                                    <i class="bi bi-eye"></i>

                                </a>

                                @can('update', $complaint)

                                    <a
                                        href="{{ route(
                                            'student.complaints.edit',
                                            $complaint
                                        ) }}"
                                        class="btn btn-sm btn-outline-info"
                                        title="Edit complaint"
                                        aria-label="Edit complaint {{ $complaint->tracking_id }}">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                @endcan

                            </div>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

@endif