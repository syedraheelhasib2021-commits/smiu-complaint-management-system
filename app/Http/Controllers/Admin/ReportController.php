<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportFilterRequest;
use App\Models\Category;
use App\Models\Complaint;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Reports and Analytics
    |--------------------------------------------------------------------------
    */

    public function index(
        ReportFilterRequest $request
    ): Response {

        Gate::authorize('viewAny', Complaint::class);

        $filters = $request->validated();

        $query = $this->filteredQuery($filters);

        /*
         * Calculate complaint status distribution.
         * Withdrawn complaints are counted separately.
         */

        $statusCounts = (clone $query)
            ->selectRaw("
                CASE
                    WHEN c.withdrawn_at IS NOT NULL
                    THEN 'withdrawn'
                    ELSE c.status
                END AS report_status,
                COUNT(*) AS total
            ")
            ->groupBy('report_status')
            ->pluck('total', 'report_status');

        $statistics = [
            'total' => (clone $query)->count(),

            'withdrawn' => (int) $statusCounts->get(
                'withdrawn',
                0
            ),
        ];

        foreach (ComplaintStatus::cases() as $status) {

            $statistics[$status->value] =
                (int) $statusCounts->get(
                    $status->value,
                    0
                );
        }

        /*
         * Open complaint count.
         */

        $statistics['open'] =
            $statistics['pending']
            + $statistics['under_review']
            + $statistics['in_progress'];

        /*
         * Calculate resolution rate.
         */

        $nonWithdrawn =
            $statistics['total']
            - $statistics['withdrawn'];

        $statistics['resolution_rate'] =
            $nonWithdrawn > 0
                ? round(
                    (
                        $statistics['resolved']
                        / $nonWithdrawn
                    ) * 100,
                    2
                )
                : null;

        /*
         * Calculate average resolution time.
         */

        $resolutionMetrics =
            $this->resolutionMetrics($query);

        $statistics['average_resolution_hours'] =
            $resolutionMetrics['average_hours'];

        $statistics['resolution_sample_count'] =
            $resolutionMetrics['sample_count'];

        /*
         * Status chart data.
         */

        $statusLabels = [];
        $statusValues = [];

        foreach (ComplaintStatus::cases() as $status) {

            $statusLabels[] = $status->label();

            $statusValues[] =
                $statistics[$status->value];
        }

        $statusLabels[] = 'Withdrawn';

        $statusValues[] =
            $statistics['withdrawn'];

        /*
         * Priority chart data.
         */

        $priorityCounts = (clone $query)
            ->selectRaw(
                'c.priority, COUNT(*) AS total'
            )
            ->groupBy('c.priority')
            ->pluck('total', 'priority');

        $priorityLabels = [];
        $priorityValues = [];

        foreach (ComplaintPriority::cases() as $priority) {

            $priorityLabels[] =
                $priority->label();

            $priorityValues[] =
                (int) $priorityCounts->get(
                    $priority->value,
                    0
                );
        }

        /*
         * Category distribution.
         */

        $categoryRows = (clone $query)
            ->select(
                'c.category_id',
                'cat.name'
            )
            ->selectRaw('COUNT(*) AS total')
            ->groupBy(
                'c.category_id',
                'cat.name'
            )
            ->orderByDesc('total')
            ->orderBy('cat.name')
            ->get();

        $categoryLabels = $categoryRows
            ->map(
                fn ($row) =>
                    $row->name ?? 'Unknown Category'
            )
            ->all();

        $categoryValues = $categoryRows
            ->map(
                fn ($row) =>
                    (int) $row->total
            )
            ->all();

        /*
         * Monthly complaint submission trends.
         */

        $monthlyRows = (clone $query)
            ->selectRaw("
                DATE_FORMAT(
                    c.created_at,
                    '%Y-%m'
                ) AS report_month,
                COUNT(*) AS total
            ")
            ->groupBy('report_month')
            ->orderBy('report_month')
            ->get();

        $monthlyLabels = $monthlyRows
            ->map(
                fn ($row) =>
                    CarbonImmutable::parse(
                        $row->report_month . '-01'
                    )->format('M Y')
            )
            ->all();

        $monthlyValues = $monthlyRows
            ->map(
                fn ($row) =>
                    (int) $row->total
            )
            ->all();

        /*
         * Recent matching complaint records.
         */

        $complaints = (clone $query)
            ->select(
                'c.*',
                'cat.name AS category_name'
            )
            ->orderByDesc('c.created_at')
            ->orderByDesc('c.id')
            ->paginate(15)
            ->appends($filters);

        $categories = Category::query()
            ->orderBy('name')
            ->get();

        /*
         * Report filter summary.
         */

        $filterSummary = [
            'From Date' =>
                $filters['from_date'] ?? 'All dates',

            'To Date' =>
                $filters['to_date'] ?? 'All dates',

            'Category' =>
                !empty($filters['category_id'])
                    ? (
                        $categories
                            ->firstWhere(
                                'id',
                                $filters['category_id']
                            )
                            ?->name
                        ?? 'Unknown Category'
                    )
                    : 'All Categories',

            'Status' =>
                !empty($filters['status'])
                    ? str(
                        $filters['status']
                    )->replace(
                        '_',
                        ' '
                    )->title()->toString()
                    : 'All Statuses',

            'Priority' =>
                !empty($filters['priority'])
                    ? ucfirst($filters['priority'])
                    : 'All Priorities',

            'Search' =>
                $filters['search'] ?? 'None',
        ];

        $charts = [
            'status' => [
                'labels' => $statusLabels,
                'values' => $statusValues,
            ],

            'priority' => [
                'labels' => $priorityLabels,
                'values' => $priorityValues,
            ],

            'category' => [
                'labels' => $categoryLabels,
                'values' => $categoryValues,
            ],

            'monthly' => [
                'labels' => $monthlyLabels,
                'values' => $monthlyValues,
            ],
        ];

        return response()->view(
            'admin.reports.index',
            compact(
                'filters',
                'statistics',
                'charts',
                'categories',
                'complaints',
                'filterSummary'
            ),
            200,
            [
                'Cache-Control' => 'private, no-store',
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Shared Filtered Complaint Query
    |--------------------------------------------------------------------------
    */

    private function filteredQuery(
        array $filters
    ): Builder {

        $query = DB::table('complaints as c')
            ->leftJoin(
                'categories as cat',
                'c.category_id',
                '=',
                'cat.id'
            );

        /*
         * Starting date.
         */

        if (!empty($filters['from_date'])) {

            $start = CarbonImmutable::parse(
                $filters['from_date']
            )->startOfDay();

            $query->where(
                'c.created_at',
                '>=',
                $start
            );
        }

        /*
         * Ending date.
         * Include the entire selected final day.
         */

        if (!empty($filters['to_date'])) {

            $end = CarbonImmutable::parse(
                $filters['to_date']
            )->addDay()->startOfDay();

            $query->where(
                'c.created_at',
                '<',
                $end
            );
        }

        /*
         * Complaint category.
         */

        if (!empty($filters['category_id'])) {

            $query->where(
                'c.category_id',
                $filters['category_id']
            );
        }

        /*
         * Complaint status.
         */

        if (!empty($filters['status'])) {

            if ($filters['status'] === 'withdrawn') {

                $query->whereNotNull(
                    'c.withdrawn_at'
                );

            } else {

                $query
                    ->whereNull('c.withdrawn_at')
                    ->where(
                        'c.status',
                        $filters['status']
                    );
            }
        }

        /*
         * Complaint priority.
         */

        if (!empty($filters['priority'])) {

            $query->where(
                'c.priority',
                $filters['priority']
            );
        }

        /*
         * Complaint search.
         */

        if (!empty($filters['search'])) {

            $pattern =
                '%' . $filters['search'] . '%';

            $query->where(
                function (Builder $builder) use ($pattern) {

                    $builder
                        ->where(
                            'c.title',
                            'like',
                            $pattern
                        )
                        ->orWhere(
                            'c.tracking_id',
                            'like',
                            $pattern
                        )
                        ->orWhere(
                            'cat.name',
                            'like',
                            $pattern
                        );
                }
            );
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Average Resolution Time
    |--------------------------------------------------------------------------
    */

    private function resolutionMetrics(
        Builder $query
    ): array {

        $firstResolution = DB::table(
            'complaint_status_histories'
        )
            ->select('complaint_id')
            ->selectRaw(
                'MIN(created_at) AS resolved_at'
            )
            ->where(
                'new_status',
                ComplaintStatus::Resolved->value
            )
            ->groupBy('complaint_id');

        $result = (clone $query)
            ->joinSub(
                $firstResolution,
                'resolution',
                function ($join) {

                    $join->on(
                        'c.id',
                        '=',
                        'resolution.complaint_id'
                    );
                }
            )
            ->where(
                'c.status',
                ComplaintStatus::Resolved->value
            )
            ->whereNull('c.withdrawn_at')
            ->whereColumn(
                'resolution.resolved_at',
                '>=',
                'c.created_at'
            )
            ->selectRaw("
                AVG(
                    TIMESTAMPDIFF(
                        SECOND,
                        c.created_at,
                        resolution.resolved_at
                    )
                ) AS average_seconds,
                COUNT(*) AS sample_count
            ")
            ->first();

        return [
            'average_hours' =>
                $result->average_seconds !== null

                    ? round(
                        (float) $result->average_seconds
                        / 3600,
                        2
                    )

                    : null,

            'sample_count' =>
                (int) $result->sample_count,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Export CSV Report
    |--------------------------------------------------------------------------
    */

    public function export(
        ReportFilterRequest $request
    ): StreamedResponse {

        Gate::authorize('viewAny', Complaint::class);

        $filters = $request->validated();

        $query = $this->filteredQuery($filters);

        $filename = 'SMIU-Complaint-Report-'
            . now()->format('Y-m-d-His')
            . '.csv';

        return response()->streamDownload(

            function () use ($query) {

                $handle = fopen(
                    'php://output',
                    'w'
                );

                if ($handle === false) {

                    throw new \RuntimeException(
                        'Unable to generate the CSV report.'
                    );
                }

                try {

                    /*
                     * UTF-8 BOM improves compatibility
                     * with Microsoft Excel.
                     */

                    fwrite(
                        $handle,
                        "\xEF\xBB\xBF"
                    );

                    fputcsv(
                        $handle,
                        [
                            'Tracking ID',
                            'Complaint Title',
                            'Category',
                            'Priority',
                            'Status',
                            'Submitted At',
                            'Last Updated At',
                            'Withdrawn At',
                        ],
                        ',',
                        '"',
                        ''
                    );

                    /*
                     * Retrieve records in manageable
                     * batches rather than loading the
                     * entire database into memory.
                     */

                    $query
                        ->select(
                            'c.id',
                            'c.tracking_id',
                            'c.title',
                            'cat.name AS category_name',
                            'c.priority',
                            'c.status',
                            'c.created_at',
                            'c.updated_at',
                            'c.withdrawn_at'
                        )
                        ->chunkById(

                            500,

                            function ($records) use ($handle) {

                                foreach ($records as $record) {

                                    $status =
                                        $record->withdrawn_at !== null
                                            ? 'Withdrawn'
                                            : (
                                                ComplaintStatus::tryFrom(
                                                    $record->status
                                                )?->label()
                                                ?? 'Unknown'
                                            );

                                    $priority =
                                        ComplaintPriority::tryFrom(
                                            $record->priority
                                        )?->label()
                                        ?? 'Unknown';

                                    fputcsv(
                                        $handle,
                                        [
                                            $this->safeCsvCell(
                                                $record->tracking_id
                                            ),

                                            $this->safeCsvCell(
                                                $record->title
                                            ),

                                            $this->safeCsvCell(
                                                $record->category_name
                                            ),

                                            $priority,

                                            $status,

                                            $record->created_at,

                                            $record->updated_at,

                                            $record->withdrawn_at
                                                ?? '',
                                        ],
                                        ',',
                                        '"',
                                        ''
                                    );
                                }
                            },

                            'c.id',
                            'id'
                        );

                } finally {

                    fclose($handle);
                }
            },

            $filename,

            [
                'Content-Type' =>
                    'text/csv; charset=UTF-8',

                'Cache-Control' =>
                    'private, no-store',

                'X-Content-Type-Options' =>
                    'nosniff',
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Protect Against CSV Formula Injection
    |--------------------------------------------------------------------------
    */

    private function safeCsvCell(
        mixed $value
    ): string {

        $text = (string) ($value ?? '');

        if (preg_match(
            '/^(?:[\s\x{FEFF}]*[=+\-@]|[\t\r\n])/u',
            $text
        )) {

            return "'" . $text;
        }

        return $text;
    }
}