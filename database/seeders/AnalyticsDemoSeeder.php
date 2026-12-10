<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Database\Seeder;

/**
 * DATA DUMMY untuk mengisi grafik analitik (enrollment tersebar 6 bulan terakhir).
 * Peserta memakai email demoNN@example.test. Aman dijalankan ulang.
 *
 *   php artisan db:seed --class=AnalyticsDemoSeeder
 */
class AnalyticsDemoSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::where('status', 'open')->orderBy('id')->get()->values();

        if ($courses->isEmpty()) {
            $this->command?->warn('Belum ada course berstatus open. Jalankan CourseShowcaseSeeder dulu.');

            return;
        }

        mt_srand(16); // hasil tetap setiap dijalankan

        $names = [
            'Rina Aulia', 'Dimas Pratama', 'Salsa Maharani', 'Fajar Ramadhan',
            'Nadia Putri', 'Bagas Saputra', 'Intan Permata', 'Rizky Hidayat',
            'Maya Lestari', 'Andi Wijaya', 'Tari Anggraini', 'Yoga Prasetyo',
        ];

        $ajax = $courses->firstWhere('code', 'AJX-01');

        // withoutEvents: data demo tidak memenuhi Audit Log
        Participant::withoutEvents(function () use ($names, $courses, $ajax) {
            Enrollment::withoutEvents(function () use ($names, $courses, $ajax) {
                foreach ($names as $i => $name) {
                    $participant = Participant::firstOrCreate(
                        ['email' => sprintf('demo%02d@example.test', $i + 1)],
                        ['name' => $name, 'phone' => sprintf('0812000%04d', $i + 1)]
                    );

                    // Ajax Praktis dibuat paling diminati
                    $picked = [];
                    if ($ajax && $i < 7) {
                        $picked[] = $ajax->id;
                    }

                    // total course per peserta: 1-2 course tambahan di luar Ajax Praktis
                    $target = min(count($picked) + 1 + mt_rand(0, 1), $courses->count());

                    while (count($picked) < $target) {
                        $id = $courses[mt_rand(0, $courses->count() - 1)]->id;
                        if (! in_array($id, $picked, true)) {
                            $picked[] = $id;
                        }
                    }

                    foreach ($picked as $courseId) {
                        $date = now()->startOfMonth()
                            ->subMonths(mt_rand(0, 5))
                            ->addDays(mt_rand(0, 26))
                            ->setTime(mt_rand(8, 20), mt_rand(0, 59));

                        if ($date->gt(now())) {
                            $date = now()->subHours(mt_rand(1, 48));
                        }

                        $enrollment = Enrollment::firstOrCreate(
                            ['participant_id' => $participant->id, 'course_id' => $courseId],
                            ['status' => 'registered']
                        );

                        if ($enrollment->wasRecentlyCreated) {
                            $enrollment->forceFill(['created_at' => $date, 'updated_at' => $date])->saveQuietly();
                        }
                    }
                }
            });
        });
    }
}
