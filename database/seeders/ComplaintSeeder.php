<?php

namespace Database\Seeders;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            throw new RuntimeException(
                'Demo complaints may only be seeded locally.'
            );
        }

        $admin = User::where(
            'email',
            'admin@smiu.example.test'
        )->firstOrFail();

        $student = User::where(
            'email',
            'student@smiu.example.test'
        )->firstOrFail();

        $studentTwo = User::where(
            'email',
            'student2@smiu.example.test'
        )->firstOrFail();

        $samples = [
            [
                'tracking_id' => 'SMIU-DEMO-0001',
                'student' => $student,
                'category' => 'IT and Technical Issues',
                'title' => 'Campus Wi-Fi connectivity issue',
                'description' => 'Students are experiencing frequent internet disconnections in the computer laboratory. Please investigate the network connection.',
                'priority' => ComplaintPriority::High,
                'days_ago' => 10,
                'statuses' => [
                    ComplaintStatus::Pending,
                    ComplaintStatus::UnderReview,
                    ComplaintStatus::InProgress,
                    ComplaintStatus::Resolved,
                ],
                'response' => 'The reported network issue has been investigated and resolved by the technical support team.',
            ],
            [
                'tracking_id' => 'SMIU-DEMO-0002',
                'student' => $student,
                'category' => 'Examination Issues',
                'title' => 'Request for examination schedule clarification',
                'description' => 'The examination schedule appears to contain conflicting information. Please confirm the correct examination date.',
                'priority' => ComplaintPriority::High,
                'days_ago' => 3,
                'statuses' => [
                    ComplaintStatus::Pending,
                    ComplaintStatus::UnderReview,
                ],
                'response' => 'Your complaint is currently being reviewed. Further information will be provided after verification.',
            ],
            [
                'tracking_id' => 'SMIU-DEMO-0003',
                'student' => $student,
                'category' => 'Library Issues',
                'title' => 'Request for additional reference books',
                'description' => 'Additional programming and database reference books would help students complete their coursework.',
                'priority' => ComplaintPriority::Low,
                'days_ago' => 1,
                'statuses' => [
                    ComplaintStatus::Pending,
                ],
                'response' => null,
            ],
            [
                'tracking_id' => 'SMIU-DEMO-0004',
                'student' => $studentTwo,
                'category' => 'Campus Facilities',
                'title' => 'Classroom projector maintenance',
                'description' => 'The classroom projector is not functioning correctly and requires maintenance.',
                'priority' => ComplaintPriority::Medium,
                'days_ago' => 5,
                'statuses' => [
                    ComplaintStatus::Pending,
                    ComplaintStatus::UnderReview,
                    ComplaintStatus::InProgress,
                ],
                'response' => 'The maintenance team has been notified and is working on the reported issue.',
            ],
            [
                'tracking_id' => 'SMIU-DEMO-0005',
                'student' => $studentTwo,
                'category' => 'Fee and Finance Issues',
                'title' => 'Request for duplicate payment adjustment',
                'description' => 'A possible duplicate payment has been reported. Please review the available payment information.',
                'priority' => ComplaintPriority::Medium,
                'days_ago' => 7,
                'statuses' => [
                    ComplaintStatus::Pending,
                    ComplaintStatus::UnderReview,
                    ComplaintStatus::Rejected,
                ],
                'response' => 'The provided information does not establish a duplicate payment. A new complaint may be submitted with supporting payment records.',
            ],
        ];

        foreach ($samples as $sample) {

            DB::transaction(function () use (
                $sample,
                $admin
            ) {
                if (
                    Complaint::where(
                        'tracking_id',
                        $sample['tracking_id']
                    )->exists()
                ) {
                    return;
                }

                $category = Category::where(
                    'name',
                    $sample['category']
                )->firstOrFail();

                $createdAt = now()->subDays(
                    $sample['days_ago']
                );

                $statuses = $sample['statuses'];

                $finalStatus = $statuses[
                    count($statuses) - 1
                ];

                $finalEventAt = $createdAt
                    ->copy()
                    ->addHours(
                        (count($statuses) - 1) * 4
                    );

                $responseAt = $finalEventAt
                    ->copy()
                    ->addMinutes(15);

                $complaint = new Complaint([
                    'user_id' => $sample['student']->id,
                    'category_id' => $category->id,
                    'tracking_id' => $sample['tracking_id'],
                    'title' => $sample['title'],
                    'description' => $sample['description'],
                    'priority' => $sample['priority'],
                    'status' => $finalStatus,
                ]);

                $complaint->forceFill([
                    'created_at' => $createdAt,
                    'updated_at' => $sample['response']
                        ? $responseAt
                        : $finalEventAt,
                ])->save();

                foreach ($statuses as $index => $status) {

                    $eventAt = $createdAt
                        ->copy()
                        ->addHours($index * 4);

                    $previousStatus = $index === 0
                        ? null
                        : $statuses[$index - 1];

                    $actorId = $index === 0
                        ? $sample['student']->id
                        : $admin->id;

                    $notes = $index === 0
                        ? 'Complaint submitted successfully.'
                        : 'Complaint status changed to '
                            . $status->label()
                            . '.';

                    $history = $complaint
                        ->statusHistories()
                        ->make([
                            'changed_by' => $actorId,
                            'event' => $index === 0
                                ? 'submitted'
                                : 'status_changed',
                            'previous_status' => $previousStatus,
                            'new_status' => $status,
                            'notes' => $notes,
                        ]);

                    $history->forceFill([
                        'created_at' => $eventAt,
                        'updated_at' => $eventAt,
                    ])->save();
                }

                if ($sample['response'] !== null) {

                    $response = $complaint
                        ->responses()
                        ->make([
                            'admin_id' => $admin->id,
                            'message' => $sample['response'],
                        ]);

                    $response->forceFill([
                        'created_at' => $responseAt,
                        'updated_at' => $responseAt,
                    ])->save();

                    $history = $complaint
                        ->statusHistories()
                        ->make([
                            'changed_by' => $admin->id,
                            'event' => 'response_added',
                            'previous_status' => $finalStatus,
                            'new_status' => $finalStatus,
                            'notes' => 'Administrator response added.',
                        ]);

                    $history->forceFill([
                        'created_at' => $responseAt,
                        'updated_at' => $responseAt,
                    ])->save();
                }
            });
        }
    }
}