<?php

namespace Database\Seeders;

use App\Models\CoursePrice;
use Illuminate\Database\Seeder;

class CoursePriceSeeder extends Seeder
{
    /**
     * Physical / online prices per course (in NGN), keyed by the course names
     * defined in config/courses.php. Safe to re-run: rows are upserted.
     */
    public const PRICES = [
        'Front End Development' => ['physical' => 250000, 'online' => 130000],
        'Back End Development' => ['physical' => 300000, 'online' => 160000],
        'Cybersecurity' => ['physical' => 350000, 'online' => 180000],
        'Mobile App Development' => ['physical' => 300000, 'online' => 160000],
        'Video Editing & Motion Graphics' => ['physical' => 150000, 'online' => 90000],
        'UI/UX Design & Product Design' => ['physical' => 200000, 'online' => 120000],
        'Social Media Marketing' => ['physical' => 150000, 'online' => 80000],
        'AI Agents & Chatbot' => ['physical' => 300000, 'online' => 160000],
        'Product Management' => ['physical' => 200000, 'online' => 120000],
        'Virtual Assistance' => ['physical' => 120000, 'online' => 70000],
        'Robotics' => ['physical' => 200000, 'online' => 120000],
    ];

    public function run(): void
    {
        foreach (config('courses.names', []) as $courses) {
            foreach ($courses as $courseName) {
                $prices = self::PRICES[$courseName] ?? null;

                if (! $prices) {
                    continue;
                }

                CoursePrice::updateOrCreate(
                    ['course_name' => $courseName],
                    [
                        'physical_price' => $prices['physical'],
                        'online_price' => $prices['online'],
                    ]
                );
            }
        }

        $this->command?->info('Course prices seeded.');
    }
}
