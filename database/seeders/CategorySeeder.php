<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Academic Issues',
                'description' => 'Complaints related to courses, classes, academic schedules and curriculum.',
            ],
            [
                'name' => 'Examination Issues',
                'description' => 'Complaints related to examinations, results, grading and assessment procedures.',
            ],
            [
                'name' => 'Faculty Complaints',
                'description' => 'Complaints concerning teaching staff and faculty-related matters.',
            ],
            [
                'name' => 'Administration Issues',
                'description' => 'Complaints related to administrative procedures and university offices.',
            ],
            [
                'name' => 'Fee and Finance Issues',
                'description' => 'Complaints concerning tuition fees, payments and financial matters.',
            ],
            [
                'name' => 'Hostel Issues',
                'description' => 'Complaints concerning student accommodation and hostel facilities.',
            ],
            [
                'name' => 'Transport Issues',
                'description' => 'Complaints concerning university transportation services.',
            ],
            [
                'name' => 'Library Issues',
                'description' => 'Complaints related to library resources, services and facilities.',
            ],
            [
                'name' => 'IT and Technical Issues',
                'description' => 'Complaints concerning internet connectivity, computer labs and university software systems.',
            ],
            [
                'name' => 'Campus Facilities',
                'description' => 'Complaints concerning classrooms, cleanliness, maintenance and campus infrastructure.',
            ],
            [
                'name' => 'Other Complaints',
                'description' => 'General complaints that do not belong to another category.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                [
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}