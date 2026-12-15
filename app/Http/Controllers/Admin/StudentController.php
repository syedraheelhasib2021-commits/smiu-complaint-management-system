<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],

            'status' => [
                'nullable',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        $query = User::query()
            ->where('role', 'student')
            ->withCount('complaints');

        if (!empty($filters['search'])) {

            $search = '%' . $filters['search'] . '%';

            $query->where(function ($builder) use ($search) {

                $builder
                    ->where('name', 'like', $search)
                    ->orWhere('email', 'like', $search)
                    ->orWhere('student_id', 'like', $search)
                    ->orWhere('department', 'like', $search);
            });
        }

        if (!empty($filters['status'])) {

            $query->where(
                'is_active',
                $filters['status'] === 'active'
            );
        }

        $students = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.students.index', compact(
            'students',
            'filters'
        ));
    }

    public function show(User $student): View
    {
        abort_unless(
            $student->isStudent(),
            404
        );

        $student->loadCount('complaints');

        $complaints = $student
            ->complaints()
            ->with('category')
            ->latest()
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.students.show', compact(
            'student',
            'complaints'
        ));
    }

    public function updateStatus(
        Request $request,
        User $student
    ): RedirectResponse {

        abort_unless(
            $student->isStudent(),
            404
        );

        $validated = $request->validate([
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $active = (bool) $validated['is_active'];

        DB::transaction(function () use (
            $student,
            $active
        ) {

            $lockedStudent = User::query()
                ->where('role', 'student')
                ->lockForUpdate()
                ->findOrFail($student->id);

            $lockedStudent->is_active = $active;

            if (!$active) {
                $lockedStudent->remember_token = null;
            }

            $lockedStudent->save();

            if (
                !$active
                && config('session.driver') === 'database'
            ) {

                DB::connection(
                    config('session.connection')
                )
                    ->table(
                        config(
                            'session.table',
                            'sessions'
                        )
                    )
                    ->where(
                        'user_id',
                        $lockedStudent->id
                    )
                    ->delete();
            }
        });

        return back()->with(
            'success',
            $active
                ? 'Student account activated successfully.'
                : 'Student account deactivated successfully.'
        );
    }
}