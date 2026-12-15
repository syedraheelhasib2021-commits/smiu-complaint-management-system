<?php

namespace App\Http\Controllers\Student;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ComplaintRequest;
use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ComplaintController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | My Complaints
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
        ]);

        $query = $request->user()
            ->complaints()
            ->with('category');

        if (!empty($filters['search'])) {

            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {

                $builder
                    ->where(
                        'title',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'tracking_id',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'description',
                        'like',
                        '%' . $search . '%'
                    );
            });
        }

        if (!empty($filters['status'])) {

            if ($filters['status'] === 'withdrawn') {

                $query->whereNotNull('withdrawn_at');

            } else {

                $query->whereNull('withdrawn_at')
                    ->where(
                        'status',
                        $filters['status']
                    );
            }
        }

        if (!empty($filters['priority'])) {

            $query->where(
                'priority',
                $filters['priority']
            );
        }

        if (!empty($filters['category_id'])) {

            $query->where(
                'category_id',
                $filters['category_id']
            );
        }

        $complaints = $query
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('student.complaints.index', compact(
            'complaints',
            'categories',
            'filters'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Display Complaint Submission Form
    |--------------------------------------------------------------------------
    */

    public function create(): View
    {
        Gate::authorize('create', Complaint::class);

        $categories = Category::active()
            ->orderBy('name')
            ->get();

        return view(
            'student.complaints.create',
            compact('categories')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store Complaint
    |--------------------------------------------------------------------------
    */

    public function store(
        ComplaintRequest $request
    ): RedirectResponse {

        Gate::authorize('create', Complaint::class);

        $validated = $request->validated();

        $storedPaths = [];

        try {

            $complaint = DB::transaction(
                function () use (
                    $request,
                    $validated,
                    &$storedPaths
                ) {

                    $this->ensureActiveCategory(
                        (int) $validated['category_id']
                    );

                    $complaint = Complaint::create([
                        'user_id' => $request->user()->id,

                        'category_id' =>
                            $validated['category_id'],

                        'tracking_id' =>
                            Complaint::generateTrackingId(),

                        'title' =>
                            $validated['title'],

                        'description' =>
                            $validated['description'],

                        'priority' =>
                            $validated['priority'],

                        'status' =>
                            ComplaintStatus::Pending,
                    ]);

                    $this->storeAttachments(
                        $complaint,
                        $request->file('attachments', []),
                        $storedPaths
                    );

                    $complaint->statusHistories()->create([
                        'changed_by' =>
                            $request->user()->id,

                        'event' =>
                            'submitted',

                        'previous_status' =>
                            null,

                        'new_status' =>
                            ComplaintStatus::Pending,

                        'notes' =>
                            'Complaint submitted successfully.',
                    ]);

                    return $complaint;
                }
            );

        } catch (Throwable $exception) {

            $this->cleanupAttachments($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route(
                'student.complaints.show',
                $complaint
            )
            ->with(
                'success',
                'Your complaint has been submitted successfully. '
                . 'Tracking ID: '
                . $complaint->tracking_id
            );
    }

    /*
    |--------------------------------------------------------------------------
    | View Complaint Details
    |--------------------------------------------------------------------------
    */

    public function show(
        Complaint $complaint
    ): View {

        Gate::authorize('view', $complaint);

        $complaint->load([
            'category',
            'attachments',
            'responses.admin',
            'statusHistories.actor',
        ]);

        return view(
            'student.complaints.show',
            compact('complaint')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Display Edit Form
    |--------------------------------------------------------------------------
    */

    public function edit(
        Complaint $complaint
    ): View {

        Gate::authorize('update', $complaint);

        $complaint->load('attachments');

        $categories = Category::active()
            ->orderBy('name')
            ->get();

        return view(
            'student.complaints.edit',
            compact(
                'complaint',
                'categories'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Pending Complaint
    |--------------------------------------------------------------------------
    */

    public function update(
        ComplaintRequest $request,
        Complaint $complaint
    ): RedirectResponse {

        $validated = $request->validated();

        $storedPaths = [];

        try {

            DB::transaction(
                function () use (
                    $request,
                    $complaint,
                    $validated,
                    &$storedPaths
                ) {

                    $lockedComplaint = Complaint::query()
                        ->lockForUpdate()
                        ->findOrFail($complaint->id);

                    Gate::authorize(
                        'update',
                        $lockedComplaint
                    );

                    $this->ensureActiveCategory(
                        (int) $validated['category_id']
                    );

                    $newFiles = $request->file(
                        'attachments',
                        []
                    );

                    $existingCount = $lockedComplaint
                        ->attachments()
                        ->count();

                    if (
                        $existingCount + count($newFiles) > 5
                    ) {

                        throw ValidationException::withMessages([
                            'attachments' =>
                                'A complaint cannot contain more than five attachments.',
                        ]);
                    }

                    $lockedComplaint->update([
                        'category_id' =>
                            $validated['category_id'],

                        'title' =>
                            $validated['title'],

                        'description' =>
                            $validated['description'],

                        'priority' =>
                            $validated['priority'],
                    ]);

                    $this->storeAttachments(
                        $lockedComplaint,
                        $newFiles,
                        $storedPaths
                    );

                    $lockedComplaint
                        ->statusHistories()
                        ->create([
                            'changed_by' =>
                                $request->user()->id,

                            'event' =>
                                'updated',

                            'previous_status' =>
                                $lockedComplaint->status,

                            'new_status' =>
                                $lockedComplaint->status,

                            'notes' =>
                                'Complaint information updated by the student.',
                        ]);
                }
            );

        } catch (Throwable $exception) {

            $this->cleanupAttachments($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route(
                'student.complaints.show',
                $complaint
            )
            ->with(
                'success',
                'Your complaint has been updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Withdraw Complaint
    |--------------------------------------------------------------------------
    */

    public function withdraw(
        Request $request,
        Complaint $complaint
    ): RedirectResponse {

        DB::transaction(
            function () use (
                $request,
                $complaint
            ) {

                $lockedComplaint = Complaint::query()
                    ->lockForUpdate()
                    ->findOrFail($complaint->id);

                Gate::authorize(
                    'withdraw',
                    $lockedComplaint
                );

                $lockedComplaint->update([
                    'withdrawn_at' => now(),
                ]);

                $lockedComplaint
                    ->statusHistories()
                    ->create([
                        'changed_by' =>
                            $request->user()->id,

                        'event' =>
                            'withdrawn',

                        'previous_status' =>
                            $lockedComplaint->status,

                        'new_status' =>
                            $lockedComplaint->status,

                        'notes' =>
                            'Complaint withdrawn by the student.',
                    ]);
            }
        );

        return redirect()
            ->route(
                'student.complaints.show',
                $complaint
            )
            ->with(
                'success',
                'Your complaint has been withdrawn.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Track Complaint
    |--------------------------------------------------------------------------
    */

    public function track(Request $request): View
    {
        $validated = $request->validate([
            'tracking_id' => [
                'nullable',
                'string',
                'max:50',
            ],
        ]);

        $trackingId = strtoupper(
            trim($validated['tracking_id'] ?? '')
        );

        $complaint = null;

        $searched = $trackingId !== '';

        if ($searched) {

            $complaint = $request->user()
                ->complaints()
                ->with([
                    'category',
                    'statusHistories.actor',
                ])
                ->where(
                    'tracking_id',
                    $trackingId
                )
                ->first();

            if ($complaint) {

                Gate::authorize(
                    'view',
                    $complaint
                );
            }
        }

        return view(
            'student.complaints.track',
            compact(
                'trackingId',
                'complaint',
                'searched'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Verify Active Category
    |--------------------------------------------------------------------------
    */

    private function ensureActiveCategory(
        int $categoryId
    ): void {

        $category = Category::active()
            ->whereKey($categoryId)
            ->lockForUpdate()
            ->first();

        if (!$category) {

            throw ValidationException::withMessages([
                'category_id' =>
                    'The selected category is no longer available.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Store Private Attachments
    |--------------------------------------------------------------------------
    */

    private function storeAttachments(
        Complaint $complaint,
        array $files,
        array &$storedPaths
    ): void {

        foreach ($files as $file) {

            if (!$file instanceof UploadedFile) {
                throw new RuntimeException(
                    'Invalid uploaded attachment.'
                );
            }

            $path = $file->store(
                'complaints',
                'local'
            );

            if ($path === false) {

                throw new RuntimeException(
                    'The complaint attachment could not be saved.'
                );
            }

            $storedPaths[] = $path;

            $originalName = basename(
                str_replace(
                    '\\',
                    '/',
                    $file->getClientOriginalName()
                )
            );

            $complaint->attachments()->create([
                'original_name' => Str::limit(
                    $originalName,
                    255,
                    ''
                ),

                'path' => $path,

                'mime_type' =>
                    $file->getMimeType()
                    ?? 'application/octet-stream',

                'size' =>
                    $file->getSize(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Clean Up Files After Failed Database Transactions
    |--------------------------------------------------------------------------
    */

    private function cleanupAttachments(
        array $storedPaths
    ): void {

        if (empty($storedPaths)) {
            return;
        }

        try {

            $deleted = Storage::disk('local')
                ->delete($storedPaths);

            if (!$deleted) {

                report(new RuntimeException(
                    'One or more uncommitted attachments could not be removed.'
                ));
            }

        } catch (Throwable $exception) {

            report($exception);
        }
    }
}