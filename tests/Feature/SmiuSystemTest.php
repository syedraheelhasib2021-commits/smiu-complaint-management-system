<?php

namespace Tests\Feature;

use App\Enums\ComplaintStatus;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SmiuSystemTest extends TestCase
{
    /*
    |--------------------------------------------------------------------------
    | Safe Database Preparation
    |--------------------------------------------------------------------------
    */

    protected function setUp(): void
    {
        parent::setUp();

        /*
         * Stop immediately unless Laravel is using
         * the dedicated testing environment.
         */

        $this->assertSame(
            'testing',
            app()->environment(),
            'Tests must run in the testing environment.'
        );

        $this->assertSame(
            'mysql',
            config('database.default')
        );

        $this->assertSame(
            'smiu_complaint_system_test',
            config('database.connections.mysql.database')
        );

        $this->assertSame(
            'smiu_test',
            config('database.connections.mysql.username')
        );

        /*
         * Verify the actual MySQL connection,
         * not just the configuration values.
         */

        $connection = DB::selectOne(
            'SELECT DATABASE() AS db_name,
                    CURRENT_USER() AS db_user'
        );

        $this->assertSame(
            'smiu_complaint_system_test',
            $connection->db_name
        );

        $this->assertSame(
            'smiu_test@127.0.0.1',
            $connection->db_user
        );

        /*
         * Rebuild ONLY the verified test database.
         * Never execute this manually against the
         * normal project database.
         */

        $this->artisan('migrate:fresh', [
            '--database' => 'mysql',
            '--force' => true,
        ])->assertExitCode(0);

        /*
         * Use the original demonstration seeders.
         */

        $this->seed();

        /*
         * Redirect uploads to an isolated
         * testing storage directory.
         */

        Storage::fake('local');
    }

    /*
    |--------------------------------------------------------------------------
    | Reusable Test Helpers
    |--------------------------------------------------------------------------
    */

    private function student(): User
    {
        return User::where(
            'email',
            'student@smiu.example.test'
        )->firstOrFail();
    }

    private function administrator(): User
    {
        return User::where(
            'email',
            'admin@smiu.example.test'
        )->firstOrFail();
    }

    private function anotherStudent(): User
    {
        return User::where('role', 'student')
            ->where('id', '!=', $this->student()->id)
            ->firstOrFail();
    }

    private function pendingComplaint(): Complaint
    {
        return Complaint::where(
            'user_id',
            $this->student()->id
        )
            ->where('status', 'pending')
            ->whereNull('withdrawn_at')
            ->firstOrFail();
    }

    private function complaintData(
        array $overrides = []
    ): array {

        $category = Category::where(
            'is_active',
            true
        )->firstOrFail();

        return array_replace([
            'category_id' => $category->id,

            'title' =>
                'Automated classroom maintenance test',

            'description' =>
                'The classroom requires maintenance because the air conditioning system is not operating correctly.',

            'priority' => 'high',

        ], $overrides);
    }

    private function switchUser(
        User $user
    ): void {

        $this->flushSession();

        $this->actingAs($user);
    }

    /*
    |--------------------------------------------------------------------------
    | Public Website
    |--------------------------------------------------------------------------
    */

    public function test_public_pages_are_accessible(): void
    {
        $pages = [
            '/',
            '/about',
            '/how-it-works',
            '/faq',
            '/contact',
            '/student/login',
            '/student/register',
            '/admin/login',
        ];

        foreach ($pages as $page) {

            $this->get($page)
                ->assertOk();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Authentication Tests
    |--------------------------------------------------------------------------
    */

    public function test_student_can_log_in(): void
    {
        $response = $this->post(
            route('student.login.store'),
            [
                'email' =>
                    'student@smiu.example.test',

                'password' =>
                    'DemoStudent!2026',
            ]
        );

        $response->assertRedirect();

        $this->assertAuthenticatedAs(
            $this->student()
        );
    }

    public function test_administrator_can_log_in(): void
    {
        $response = $this->post(
            route('admin.login.store'),
            [
                'email' =>
                    'admin@smiu.example.test',

                'password' =>
                    'DemoAdmin!2026',
            ]
        );

        $response->assertRedirect();

        $this->assertAuthenticatedAs(
            $this->administrator()
        );
    }

    public function test_invalid_password_is_rejected(): void
    {
        $this->post(
            route('student.login.store'),
            [
                'email' =>
                    'student@smiu.example.test',

                'password' =>
                    'IncorrectPassword!123',
            ]
        );

        $this->assertGuest();
    }

    public function test_student_cannot_use_admin_login(): void
    {
        $this->post(
            route('admin.login.store'),
            [
                'email' =>
                    'student@smiu.example.test',

                'password' =>
                    'DemoStudent!2026',
            ]
        );

        $this->assertGuest();
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $this->actingAs(
            $this->student()
        );

        $this->post(
            route('logout')
        )->assertRedirect();

        $this->assertGuest();
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization Tests
    |--------------------------------------------------------------------------
    */

    public function test_guest_cannot_access_student_dashboard(): void
    {
        $this->get(
            route('student.dashboard')
        )->assertRedirect();

        $this->assertGuest();
    }

    public function test_student_cannot_access_admin_routes(): void
    {
        $this->actingAs(
            $this->student()
        );

        $routes = [
            'admin.dashboard',
            'admin.complaints.index',
            'admin.categories.index',
            'admin.students.index',
            'admin.reports.index',
            'admin.reports.export',
        ];

        foreach ($routes as $routeName) {

            $this->get(
                route($routeName)
            )->assertForbidden();
        }
    }

    public function test_admin_cannot_access_student_dashboard(): void
    {
        $this->actingAs(
            $this->administrator()
        );

        $this->get(
            route('student.dashboard')
        )->assertForbidden();
    }

    public function test_student_cannot_view_another_students_complaint(): void
    {
        $complaint = Complaint::where(
            'user_id',
            $this->anotherStudent()->id
        )->firstOrFail();

        $this->actingAs(
            $this->student()
        );

        $this->get(
            route(
                'student.complaints.show',
                $complaint
            )
        )->assertForbidden();

        $this->get(
            route(
                'student.complaints.edit',
                $complaint
            )
        )->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | Student Dashboard
    |--------------------------------------------------------------------------
    */

    public function test_student_dashboard_contains_own_statistics(): void
    {
        $student = $this->student();

        $expectedTotal = Complaint::where(
            'user_id',
            $student->id
        )->count();

        $this->actingAs($student);

        $response = $this->get(
            route('student.dashboard')
        );

        $response
            ->assertOk()
            ->assertViewIs('student.dashboard')
            ->assertViewHas(
                'statistics',
                fn ($statistics) =>
                    $statistics['total'] === $expectedTotal
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Complaint Submission
    |--------------------------------------------------------------------------
    */

    public function test_student_can_submit_complaint(): void
    {
        $student = $this->student();

        $this->actingAs($student);

        $response = $this->post(
            route('student.complaints.store'),
            $this->complaintData()
        );

        $response
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $complaint = Complaint::where(
            'user_id',
            $student->id
        )
            ->where(
                'title',
                'Automated classroom maintenance test'
            )
            ->firstOrFail();

        $this->assertNotEmpty(
            $complaint->tracking_id
        );

        $this->assertSame(
            ComplaintStatus::Pending,
            $complaint->status
        );

        $this->assertDatabaseHas(
            'complaint_status_histories',
            [
                'complaint_id' => $complaint->id,
                'new_status' => 'pending',
                'event' => 'submitted',
            ]
        );

        $response->assertRedirect(
            route(
                'student.complaints.show',
                $complaint
            )
        );
    }

    public function test_invalid_complaint_data_is_rejected(): void
    {
        $this->actingAs(
            $this->student()
        );

        $before = Complaint::count();

        $response = $this->from(
            route('student.complaints.create')
        )->post(
            route('student.complaints.store'),
            [
                'category_id' => 999999,
                'title' => 'A',
                'description' => 'Short',
                'priority' => 'invalid',
            ]
        );

        $response->assertSessionHasErrors([
            'category_id',
            'title',
            'description',
            'priority',
        ]);

        $this->assertSame(
            $before,
            Complaint::count()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Attachment Tests
    |--------------------------------------------------------------------------
    */

    public function test_private_attachment_upload_and_download(): void
    {
        $student = $this->student();

        $this->actingAs($student);

        $file = UploadedFile::fake()->create(
            'evidence.pdf',
            100,
            'application/pdf'
        );

        $response = $this->post(
            route('student.complaints.store'),
            $this->complaintData([
                'attachments' => [$file],
            ])
        );

        $response
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $complaint = Complaint::where(
            'user_id',
            $student->id
        )->latest('id')->firstOrFail();

        $attachment = $complaint
            ->attachments()
            ->firstOrFail();

        $this->assertTrue(
            Storage::disk('local')
                ->exists($attachment->path)
        );

        $downloadUrl = route(
            'attachments.download',
            $attachment
        );

        /*
         * The complaint owner can download.
         */

        $this->get($downloadUrl)
            ->assertOk()
            ->assertDownload();

        /*
         * Another student cannot download.
         */

        $this->switchUser(
            $this->anotherStudent()
        );

        $this->get($downloadUrl)
            ->assertForbidden();

        /*
         * The administrator can download.
         */

        $this->switchUser(
            $this->administrator()
        );

        $this->get($downloadUrl)
            ->assertOk()
            ->assertDownload();
    }

    public function test_unsupported_attachment_is_rejected(): void
    {
        $this->actingAs(
            $this->student()
        );

        $file = UploadedFile::fake()->create(
            'unsupported.exe',
            10,
            'application/octet-stream'
        );

        $before = Complaint::count();

        $this->post(
            route('student.complaints.store'),
            $this->complaintData([
                'attachments' => [$file],
            ])
        )->assertSessionHasErrors(
            'attachments.0'
        );

        $this->assertSame(
            $before,
            Complaint::count()
        );
    }

    public function test_oversized_attachment_is_rejected(): void
    {
        $this->actingAs(
            $this->student()
        );

        $file = UploadedFile::fake()->create(
            'oversized.pdf',
            6000,
            'application/pdf'
        );

        $this->post(
            route('student.complaints.store'),
            $this->complaintData([
                'attachments' => [$file],
            ])
        )->assertSessionHasErrors(
            'attachments.0'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Complaint Editing
    |--------------------------------------------------------------------------
    */

    public function test_student_can_edit_pending_complaint(): void
    {
        $complaint = $this->pendingComplaint();

        $trackingId = $complaint->tracking_id;

        $this->actingAs(
            $this->student()
        );

        $response = $this->patch(
            route(
                'student.complaints.update',
                $complaint
            ),
            $this->complaintData([
                'title' =>
                    'Updated classroom maintenance complaint',
            ])
        );

        $response
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas(
            'complaints',
            [
                'id' => $complaint->id,

                'title' =>
                    'Updated classroom maintenance complaint',

                'tracking_id' =>
                    $trackingId,
            ]
        );

        $this->assertDatabaseHas(
            'complaint_status_histories',
            [
                'complaint_id' => $complaint->id,
                'event' => 'updated',
            ]
        );
    }

    public function test_student_cannot_edit_resolved_complaint(): void
    {
        $student = $this->student();

        $complaint = Complaint::where(
            'user_id',
            $student->id
        )->where(
            'status',
            'resolved'
        )->firstOrFail();

        $this->actingAs($student);

        $this->patch(
            route(
                'student.complaints.update',
                $complaint
            ),
            $this->complaintData()
        )->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | Complaint Withdrawal and Tracking
    |--------------------------------------------------------------------------
    */

    public function test_student_can_withdraw_pending_complaint(): void
    {
        $complaint = $this->pendingComplaint();

        $this->actingAs(
            $this->student()
        );

        $this->patch(
            route(
                'student.complaints.withdraw',
                $complaint
            )
        )->assertRedirect();

        $complaint->refresh();

        $this->assertNotNull(
            $complaint->withdrawn_at
        );

        $this->assertDatabaseHas(
            'complaint_status_histories',
            [
                'complaint_id' => $complaint->id,
                'event' => 'withdrawn',
            ]
        );

        $this->get(
            route(
                'student.complaints.edit',
                $complaint
            )
        )->assertForbidden();
    }

    public function test_student_can_track_own_complaint(): void
    {
        $complaint = $this->pendingComplaint();

        $this->actingAs(
            $this->student()
        );

        $this->get(
            route(
                'student.complaints.track',
                [
                    'tracking_id' =>
                        $complaint->tracking_id,
                ]
            )
        )
            ->assertOk()
            ->assertSee(
                $complaint->tracking_id
            )
            ->assertSee(
                'Complaint Found'
            );
    }

    public function test_tracking_does_not_reveal_other_students_complaints(): void
    {
        $complaint = Complaint::where(
            'user_id',
            $this->anotherStudent()->id
        )->firstOrFail();

        $this->actingAs(
            $this->student()
        );

        $this->get(
            route(
                'student.complaints.track',
                [
                    'tracking_id' =>
                        $complaint->tracking_id,
                ]
            )
        )
            ->assertOk()
            ->assertSee(
                'Complaint Not Found'
            )
            ->assertDontSee(
                $complaint->title
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator Dashboard
    |--------------------------------------------------------------------------
    */

    public function test_admin_dashboard_uses_database_statistics(): void
    {
        $expectedComplaints = Complaint::count();

        $expectedStudents = User::where(
            'role',
            'student'
        )->count();

        $this->actingAs(
            $this->administrator()
        );

        $this->get(
            route('admin.dashboard')
        )
            ->assertOk()
            ->assertViewHas(
                'statistics',
                fn ($statistics) =>
                    $statistics['total'] === $expectedComplaints
                    && $statistics['students'] === $expectedStudents
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator Complaint Workflow
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_complete_complaint_workflow(): void
    {
        $complaint = $this->pendingComplaint();

        $this->actingAs(
            $this->administrator()
        );

        $transitions = [
            ['pending', 'under_review'],
            ['under_review', 'in_progress'],
            ['in_progress', 'resolved'],
        ];

        foreach ($transitions as [$previous, $next]) {

            $response = $this->patch(
                route(
                    'admin.complaints.status',
                    $complaint
                ),
                [
                    'expected_status' => $previous,

                    'status' => $next,

                    'notes' =>
                        'Automated testing status update.',
                ]
            );

            $response
                ->assertRedirect()
                ->assertSessionHasNoErrors();

            $this->assertDatabaseHas(
                'complaints',
                [
                    'id' => $complaint->id,
                    'status' => $next,
                ]
            );

            $this->assertDatabaseHas(
                'complaint_status_histories',
                [
                    'complaint_id' => $complaint->id,

                    'previous_status' => $previous,

                    'new_status' => $next,
                ]
            );
        }

        $this->assertSame(
            ComplaintStatus::Resolved,
            $complaint->fresh()->status
        );
    }

    public function test_invalid_status_transition_is_blocked(): void
    {
        $complaint = $this->pendingComplaint();

        $this->actingAs(
            $this->administrator()
        );

        $response = $this->patch(
            route(
                'admin.complaints.status',
                $complaint
            ),
            [
                'expected_status' => 'pending',
                'status' => 'resolved',

                'notes' =>
                    'Attempt to skip mandatory review.',
            ]
        );

        if ($response->getStatusCode() === 403) {

            $response->assertForbidden();

        } else {

            $response->assertSessionHasErrors(
                'status'
            );
        }

        $this->assertDatabaseHas(
            'complaints',
            [
                'id' => $complaint->id,
                'status' => 'pending',
            ]
        );
    }

    public function test_admin_response_is_visible_to_student(): void
    {
        $complaint = $this->pendingComplaint();

        $message =
            'Your complaint has been forwarded to the maintenance department.';

        $this->actingAs(
            $this->administrator()
        );

        $this->patch(
            route(
                'admin.complaints.status',
                $complaint
            ),
            [
                'expected_status' => 'pending',
                'status' => 'under_review',
                'notes' => 'Complaint review started.',
            ]
        )->assertSessionHasNoErrors();

        $this->post(
            route(
                'admin.complaints.respond',
                $complaint
            ),
            [
                'message' => $message,
            ]
        )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas(
            'complaint_responses',
            [
                'complaint_id' => $complaint->id,
                'message' => $message,
            ]
        );

        $this->switchUser(
            $this->student()
        );

        $this->get(
            route(
                'student.complaints.show',
                $complaint
            )
        )
            ->assertOk()
            ->assertSee($message)
            ->assertSee('Under Review');
    }

    /*
    |--------------------------------------------------------------------------
    | Category Management
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_manage_categories(): void
    {
        $this->actingAs(
            $this->administrator()
        );

        $this->post(
            route('admin.categories.store'),
            [
                'name' =>
                    'Automated Testing Category',

                'description' =>
                    'Temporary category used by PHPUnit.',
            ]
        )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $category = Category::where(
            'name',
            'Automated Testing Category'
        )->firstOrFail();

        $this->patch(
            route(
                'admin.categories.update',
                $category
            ),
            [
                'name' =>
                    'Updated Testing Category',

                'description' =>
                    'Updated test category description.',
            ]
        )->assertSessionHasNoErrors();

        $this->assertDatabaseHas(
            'categories',
            [
                'id' => $category->id,

                'name' =>
                    'Updated Testing Category',
            ]
        );

        $this->patch(
            route(
                'admin.categories.status',
                $category
            ),
            [
                'is_active' => 0,
            ]
        )->assertRedirect();

        $this->assertDatabaseHas(
            'categories',
            [
                'id' => $category->id,
                'is_active' => 0,
            ]
        );

        $this->switchUser(
            $this->student()
        );

        $this->get(
            route('student.complaints.create')
        )
            ->assertOk()
            ->assertViewHas(
                'categories',
                fn ($categories) =>
                    !$categories->contains(
                        'id',
                        $category->id
                    )
            );

        $this->switchUser(
            $this->administrator()
        );

        $this->patch(
            route(
                'admin.categories.status',
                $category
            ),
            [
                'is_active' => 1,
            ]
        )->assertRedirect();

        $this->assertDatabaseHas(
            'categories',
            [
                'id' => $category->id,
                'is_active' => 1,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Student Account Management
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_deactivate_and_reactivate_student(): void
    {
        $student = $this->student();

        $this->actingAs(
            $this->administrator()
        );

        $this->patch(
            route(
                'admin.students.status',
                $student
            ),
            [
                'is_active' => 0,
            ]
        )->assertRedirect();

        $this->assertDatabaseHas(
            'users',
            [
                'id' => $student->id,
                'is_active' => 0,
            ]
        );

        $this->patch(
            route(
                'admin.students.status',
                $student
            ),
            [
                'is_active' => 1,
            ]
        )->assertRedirect();

        $this->assertDatabaseHas(
            'users',
            [
                'id' => $student->id,
                'is_active' => 1,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Profile and Password
    |--------------------------------------------------------------------------
    */

    public function test_student_can_update_profile(): void
    {
        $student = $this->student();

        $this->actingAs($student);

        $this->patch(
            route('profile.update'),
            [
                'name' => $student->name,
                'email' => $student->email,
                'department' => $student->department,
                'phone' => '03000000000',

                'current_password' =>
                    'DemoStudent!2026',
            ]
        )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas(
            'users',
            [
                'id' => $student->id,
                'phone' => '03000000000',
            ]
        );
    }

    public function test_password_change_stores_hashed_password(): void
    {
        $student = $this->student();

        $this->actingAs($student);

        $newPassword = 'NewTestPassword!2026';

        $this->patch(
            route('profile.password.update'),
            [
                'current_password' =>
                    'DemoStudent!2026',

                'password' =>
                    $newPassword,

                'password_confirmation' =>
                    $newPassword,
            ]
        )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $student->refresh();

        $this->assertNotSame(
            $newPassword,
            $student->password
        );

        $this->assertTrue(
            Hash::check(
                $newPassword,
                $student->password
            )
        );

        $this->assertGuest();
    }

    /*
    |--------------------------------------------------------------------------
    | Reports and Analytics
    |--------------------------------------------------------------------------
    */

    public function test_report_statistics_match_database(): void
    {
        $total = Complaint::count();

        $withdrawn = Complaint::whereNotNull(
            'withdrawn_at'
        )->count();

        $resolved = Complaint::where(
            'status',
            'resolved'
        )->whereNull(
            'withdrawn_at'
        )->count();

        $expectedRate = $total - $withdrawn > 0

            ? round(
                $resolved / ($total - $withdrawn) * 100,
                2
            )

            : null;

        $this->actingAs(
            $this->administrator()
        );

        $response = $this->get(
            route('admin.reports.index')
        );

        $response
            ->assertOk()
            ->assertViewIs(
                'admin.reports.index'
            );

        $statistics = $response->viewData(
            'statistics'
        );

        $this->assertSame(
            $total,
            $statistics['total']
        );

        $this->assertSame(
            $withdrawn,
            $statistics['withdrawn']
        );

        $this->assertSame(
            $resolved,
            $statistics['resolved']
        );

        $this->assertEquals(
            $expectedRate,
            $statistics['resolution_rate']
        );

        $charts = $response->viewData(
            'charts'
        );

        $this->assertSame(
            $total,
            array_sum(
                $charts['category']['values']
            )
        );

        $this->assertSame(
            $total,
            array_sum(
                $charts['priority']['values']
            )
        );
    }

    public function test_average_resolution_time_is_calculated_from_history(): void
    {
        $complaint = Complaint::where(
            'status',
            'resolved'
        )->whereNull(
            'withdrawn_at'
        )->firstOrFail();

        /*
         * Create a known 48-hour resolution interval
         * using existing seeded test records.
         */

        DB::table('complaints')
            ->where('id', $complaint->id)
            ->update([
                'created_at' =>
                    '2026-01-01 10:00:00',
            ]);

        $updatedHistories = DB::table(
            'complaint_status_histories'
        )
            ->where(
                'complaint_id',
                $complaint->id
            )
            ->where(
                'new_status',
                'resolved'
            )
            ->update([
                'created_at' =>
                    '2026-01-03 10:00:00',
            ]);

        $this->assertGreaterThan(
            0,
            $updatedHistories
        );

        $this->actingAs(
            $this->administrator()
        );

        $response = $this->get(
            route(
                'admin.reports.index',
                [
                    'search' =>
                        $complaint->tracking_id,
                ]
            )
        );

        $response->assertOk();

        $statistics = $response->viewData(
            'statistics'
        );

        $this->assertSame(
            1,
            $statistics['resolution_sample_count']
        );

        $this->assertEqualsWithDelta(
            48.0,
            $statistics['average_resolution_hours'],
            0.01
        );
    }

    public function test_report_filters_and_empty_results_work(): void
    {
        $this->actingAs(
            $this->administrator()
        );

        $response = $this->get(
            route(
                'admin.reports.index',
                [
                    'from_date' => '1900-01-01',
                    'to_date' => '1900-01-02',
                ]
            )
        );

        $response->assertOk();

        $statistics = $response->viewData(
            'statistics'
        );

        $this->assertSame(
            0,
            $statistics['total']
        );

        $this->assertNull(
            $statistics['resolution_rate']
        );

        $this->assertNull(
            $statistics['average_resolution_hours']
        );
    }

    public function test_report_rejects_invalid_date_range(): void
    {
        $this->actingAs(
            $this->administrator()
        );

        $this->from(
            route('admin.reports.index')
        )->get(
            route(
                'admin.reports.index',
                [
                    'from_date' => '2026-12-20',
                    'to_date' => '2026-12-10',
                ]
            )
        )->assertSessionHasErrors(
            'to_date'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CSV Export
    |--------------------------------------------------------------------------
    */

    public function test_csv_export_respects_filters_and_escapes_formulas(): void
    {
        $complaint = $this->pendingComplaint();

        $otherComplaint = Complaint::where(
            'id',
            '!=',
            $complaint->id
        )->firstOrFail();

        /*
         * Harmless formula-like title used to verify
         * spreadsheet formula injection protection.
         */

        $complaint->update([
            'title' => '=1+1',
        ]);

        $this->actingAs(
            $this->administrator()
        );

        $response = $this->get(
            route(
                'admin.reports.export',
                [
                    'search' =>
                        $complaint->tracking_id,
                ]
            )
        );

        $response
            ->assertOk()
            ->assertDownload();

        $content = $response->streamedContent();

        $this->assertStringContainsString(
            $complaint->tracking_id,
            $content
        );

        $this->assertStringNotContainsString(
            $otherComplaint->tracking_id,
            $content
        );

        $this->assertStringContainsString(
            "'=1+1",
            $content
        );

        $this->assertStringNotContainsString(
            'student@smiu.example.test',
            $content
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Error Handling
    |--------------------------------------------------------------------------
    */

    public function test_missing_complaint_returns_404(): void
    {
        $this->actingAs(
            $this->student()
        );

        $this->get(
            route(
                'student.complaints.show',
                999999999
            )
        )->assertNotFound();
    }
}