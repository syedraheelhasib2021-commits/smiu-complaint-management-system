<?php

namespace App\Http\Controllers\Student;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $complaintQuery = $user->complaints();

        $totalComplaints = (clone $complaintQuery)->count();

        $withdrawnComplaints = (clone $complaintQuery)
            ->whereNotNull('withdrawn_at')
            ->count();

        $statusCounts = (clone $complaintQuery)
            ->whereNull('withdrawn_at')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statistics = [
            'total' => $totalComplaints,

            'pending' => (int) $statusCounts->get(
                ComplaintStatus::Pending->value,
                0
            ),

            'under_review' => (int) $statusCounts->get(
                ComplaintStatus::UnderReview->value,
                0
            ),

            'in_progress' => (int) $statusCounts->get(
                ComplaintStatus::InProgress->value,
                0
            ),

            'resolved' => (int) $statusCounts->get(
                ComplaintStatus::Resolved->value,
                0
            ),

            'rejected' => (int) $statusCounts->get(
                ComplaintStatus::Rejected->value,
                0
            ),

            'withdrawn' => $withdrawnComplaints,
        ];

        $recentComplaints = $user->complaints()
            ->with('category')
            ->latest()
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $chartLabels = [
            'Pending',
            'Under Review',
            'In Progress',
            'Resolved',
            'Rejected',
            'Withdrawn',
        ];

        $chartValues = [
            $statistics['pending'],
            $statistics['under_review'],
            $statistics['in_progress'],
            $statistics['resolved'],
            $statistics['rejected'],
            $statistics['withdrawn'],
        ];

        return view('student.dashboard', compact(
            'user',
            'statistics',
            'recentComplaints',
            'chartLabels',
            'chartValues'
        ));
    }
}