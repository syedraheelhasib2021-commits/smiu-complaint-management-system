<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreComplaintResponseRequest;
use App\Http\Requests\Admin\UpdateComplaintStatusRequest;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintResponse;
use App\Models\User;
use App\Services\ComplaintWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    private const STATUS_EVENT = 'status_changed';

    private const RESPONSE_EVENT = 'response_added';

    /*
    |--------------------------------------------------------------------------
    | List All Complaints
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Complaint::class);

        $filters = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],

            'status' => [
                'nullable',
                Rule::in([
                    ...ComplaintStatus::values(),
                    'withdrawn',
                ]),
            ],

            'priority' => [
                'nullable',
                Rule::enum(ComplaintPriority::class),
            ],

            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            'student_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],
        ]);

        $query = Complaint::query()
            ->leftJoin(
                'users as students',
                'complaints.user_id',
                '=',
                'students.id'
            )
            ->select(
                'complaints.*',
                'students.name as student_name'
            )
            ->with('category');

        if (!empty($filters['search'])) {

            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {

                $pattern = '%' . $search . '%';

                $builder
                    ->where(
                        'complaints.title',
                        'like',
                        $pattern
                    )
                    ->orWhere(
                        'complaints.tracking_id',
                        'like',
                        $pattern
                    )
                    ->orWhere(
                        'complaints.description',
                        'like',
                        $pattern
                    )
                    ->orWhere(
                        'students.name',
                        'like',
                        $pattern
                    )
                    ->orWhere(
                        'students.student_id',
                        'like',
                        $pattern
                    );
            });
        }

        if (!empty($filters['status'])) {

            if ($filters['status'] === 'withdrawn') {

                $query->whereNotNull(
                    'complaints.withdrawn_at'
                );

            } else {

                $query
                    ->whereNull('complaints.withdrawn_at')
                    ->where(
                        'complaints.status',
                        $filters['status']
                    );
            }
        }

        if (!empty($filters['priority'])) {

            $query->where(
                'complaints.priority',
                $filters['priority']
            );
        }

        if (!empty($filters['category_id'])) {

            $query->where(
                'complaints.category_id',
                $filters['category_id']
            );
        }

        if (!empty($filters['student_id'])) {

            $query->where(
                'complaints.user_id',
                $filters['student_id']
            );
        }

        $complaints = $query
            ->orderByDesc('complaints.created_at')
            ->orderByDesc('complaints.id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.complaints.index', compact(
            'complaints',
            'categories',
            'filters'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | View Individual Complaint
    |--------------------------------------------------------------------------
    */

    public function show(Complaint $complaint): View
    {
        Gate::authorize('view', $complaint);

        $complaint->load([
            'category',
            'attachments',
            'responses.admin',
            'statusHistories.actor',
        ]);

        $student = User::findOrFail(
            $complaint->user_id
        );

        $allowedStatuses = ComplaintWorkflow::allowed(
            $complaint
        );

        return view('admin.complaints.show', compact(
            'complaint',
            'student',
            'allowedStatuses'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Complaint Status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(
        UpdateComplaintStatusRequest $request,
        Complaint $complaint
    ): RedirectResponse {

        $validated = $request->validated();

        $newStatus = ComplaintStatus::from(
            $validated['status']
        );

        DB::transaction(function () use (
            $request,
            $complaint,
            $validated,
            $newStatus
        ) {

            $lockedComplaint = Complaint::query()
                ->lockForUpdate()
                ->findOrFail($complaint->id);

            Gate::authorize(
                'updateStatus',
                $lockedComplaint
            );

            $previousStatus = $lockedComplaint->status;

            if (
                $previousStatus->value
                !== $validated['expected_status']
            ) {

                throw ValidationException::withMessages([
                    'status' =>
                        'This complaint has changed. Refresh the page before updating its status.',
                ]);
            }

            if (
                !ComplaintWorkflow::canTransition(
                    $lockedComplaint,
                    $newStatus
                )
            ) {

                throw ValidationException::withMessages([
                    'status' =>
                        'This complaint status transition is not permitted.',
                ]);
            }

            $lockedComplaint->status = $newStatus;

            $lockedComplaint->save();

            $lockedComplaint->statusHistories()->create([
                'changed_by' =>
                    $request->user()->id,

                'event' =>
                    self::STATUS_EVENT,

                'previous_status' =>
                    $previousStatus,

                'new_status' =>
                    $newStatus,

                'notes' =>
                    $validated['notes']
                    ?? 'Status changed from '
                    . $previousStatus->label()
                    . ' to '
                    . $newStatus->label()
                    . '.',
            ]);
        });

        return redirect()
            ->route(
                'admin.complaints.show',
                $complaint
            )
            ->with(
                'success',
                'Complaint status updated successfully to '
                . $newStatus->label()
                . '.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Send Administrator Response
    |--------------------------------------------------------------------------
    */

    public function respond(
        StoreComplaintResponseRequest $request,
        Complaint $complaint
    ): RedirectResponse {

        $validated = $request->validated();

        DB::transaction(function () use (
            $request,
            $complaint,
            $validated
        ) {

            $lockedComplaint = Complaint::query()
                ->lockForUpdate()
                ->findOrFail($complaint->id);

            Gate::authorize(
                'respond',
                $lockedComplaint
            );

            $response = new ComplaintResponse();

            $response->message =
                $validated['message'];

            $response->admin()->associate(
                $request->user()
            );

            $lockedComplaint
                ->responses()
                ->save($response);

            $lockedComplaint
                ->statusHistories()
                ->create([
                    'changed_by' =>
                        $request->user()->id,

                    'event' =>
                        self::RESPONSE_EVENT,

                    'previous_status' =>
                        $lockedComplaint->status,

                    'new_status' =>
                        $lockedComplaint->status,

                    'notes' =>
                        'An administrator response was added.',
                ]);

            $lockedComplaint->touch();
        });

        return redirect()
            ->route(
                'admin.complaints.show',
                $complaint
            )
            ->with(
                'success',
                'Your response has been sent successfully.'
            );
    }
}