<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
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

        $query = Category::query()
            ->select('categories.*')
            ->addSelect([
                'complaints_count' => Complaint::query()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'complaints.category_id',
                        'categories.id'
                    ),
            ]);

        if (!empty($filters['search'])) {

            $query->where(
                'name',
                'like',
                '%' . $filters['search'] . '%'
            );
        }

        if (!empty($filters['status'])) {

            $query->where(
                'is_active',
                $filters['status'] === 'active'
            );
        }

        $categories = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact(
            'categories',
            'filters'
        ));
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'hasDescription' => Schema::hasColumn(
                'categories',
                'description'
            ),
        ]);
    }

    public function store(
        CategoryRequest $request
    ): RedirectResponse {

        $validated = $request->validated();

        $category = new Category();

        $category->name = $validated['name'];

        $category->is_active = true;

        if (Schema::hasColumn('categories', 'slug')) {

            $base = Str::limit(
                Str::slug($validated['name']),
                60,
                ''
            );

            $category->slug = ($base ?: 'category')
                . '-'
                . Str::lower(Str::random(12));
        }

        if (Schema::hasColumn('categories', 'description')) {

            $category->description =
                $validated['description'] ?? null;
        }

        $category->save();

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Complaint category created successfully.'
            );
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,

            'hasDescription' => Schema::hasColumn(
                'categories',
                'description'
            ),
        ]);
    }

    public function update(
        CategoryRequest $request,
        Category $category
    ): RedirectResponse {

        $validated = $request->validated();

        $category->name = $validated['name'];

        if (Schema::hasColumn('categories', 'description')) {

            $category->description =
                $validated['description'] ?? null;
        }

        $category->save();

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Complaint category updated successfully.'
            );
    }

    public function updateStatus(
        Request $request,
        Category $category
    ): RedirectResponse {

        $validated = $request->validate([
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $active = (bool) $validated['is_active'];

        DB::transaction(function () use (
            $category,
            $active
        ) {

            $lockedCategory = Category::query()
                ->lockForUpdate()
                ->findOrFail($category->id);

            $lockedCategory->is_active = $active;

            $lockedCategory->save();
        });

        return back()->with(
            'success',
            $active
                ? 'Category activated successfully.'
                : 'Category deactivated successfully.'
        );
    }
}