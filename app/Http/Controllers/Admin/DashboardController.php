<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statistics = [
            'students' => User::where(
                'role',
                'student'
            )->count(),

            'active_students' => User::where(
                'role',
                'student'
            )->where('is_active', true)->count(),

            'total' => Complaint::count(),

            'withdrawn' => Complaint::whereNotNull(
                'withdrawn_at'
            )->count(),
        ];

        $statusCounts = DB::table('complaints')
            ->whereNull('withdrawn_at')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        foreach (ComplaintStatus::cases() as $status) {

            $statistics[$status->value] = (int)
                $statusCounts->get(
                    $status->value,
                    0
                );
        }

        /*
         * Monthly complaint trends:
         * current month and previous five months.
         */

        $monthlyLabels = [];
        $monthlyValues = [];

        $firstMonth = now()
            ->startOfMonth()
            ->subMonths(5);

        for ($i = 0; $i < 6; $i++) {

            $start = $firstMonth
                ->copy()
                ->addMonths($i);

            $end = $start
                ->copy()
                ->addMonth();

            $monthlyLabels[] = $start->format('M Y');

            $monthlyValues[] = Complaint::query()
                ->where('created_at', '>=', $start)
                ->where('created_at', '<', $end)
                ->count();
        }

        /*
         * Complaint distribution by category.
         * Includes historical withdrawn complaints.
         */

        $categoryDistribution = DB::table('categories')
            ->leftJoin(
                'complaints',
                'categories.id',
                '=',
                'complaints.category_id'
            )
            ->select(
                'categories.id',
                'categories.name'
            )
            ->selectRaw(
                'COUNT(complaints.id) as total'
            )
            ->groupBy(
                'categories.id',
                'categories.name'
            )
            ->orderByDesc('total')
            ->orderBy('categories.name')
            ->get();

        $categoryLabels = $categoryDistribution
            ->pluck('name')
            ->values()
            ->all();

        $categoryValues = $categoryDistribution
            ->pluck('total')
            ->map(fn ($total) => (int) $total)
            ->values()
            ->all();

        $recentComplaints = Complaint::query()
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
            ->with('category')
            ->orderByDesc('complaints.created_at')
            ->orderByDesc('complaints.id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'statistics',
            'monthlyLabels',
            'monthlyValues',
            'categoryLabels',
            'categoryValues',
            'recentComplaints'
        ));
    }
}