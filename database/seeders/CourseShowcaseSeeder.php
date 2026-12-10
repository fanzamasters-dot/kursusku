<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * 10 course contoh LENGKAP (deskripsi + cover + icon).
 * Cover/icon dibuat otomatis sebagai file SVG di public/uploads/courses/.
 * Aman dijalankan ulang (firstOrCreate berdasarkan code).
 *
 *   php artisan db:seed --class=CourseShowcaseSeeder
 */
class CourseShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        // [code, nama, deskripsi, biaya, kuota, offset hari mulai, status, warna]
        $items = [
            ['AJX-01', 'Ajax Praktis', 'Request asynchronous dan update UI tanpa reload.', 300000, 35, -20, 'open', '#2d8fd5'],
            ['BLD-01', 'Blade Template Lanjutan', 'Layout, component, dan reuse template dengan Blade.', 300000, 20, 9, 'open', '#ef4444'],
            ['BST-01', 'Bootstrap Dasar', 'Grid, komponen, dan utility Bootstrap 5.', 225000, 30, 14, 'open', '#7c3aed'],
            ['DB-03', 'Database Review', 'Review desain tabel, relasi, dan query SQL.', 350000, 20, -60, 'closed', '#16a34a'],
            ['ELQ-01', 'Eloquent Relations', 'hasMany, belongsTo, dan eager loading pada Eloquent.', 400000, 20, 21, 'draft', '#475569'],
            ['GIT-01', 'Git dan GitHub', 'Version control: commit, branch, merge, dan push ke GitHub.', 200000, 30, 16, 'open', '#f97316'],
            ['JS-01', 'JavaScript Dasar', 'Variabel, function, DOM, dan event pada browser.', 275000, 30, 8, 'open', '#ca8a04'],
            ['LCR-01', 'Laravel CRUD', 'Route, controller, validation, dan CRUD lengkap.', 350000, 25, 12, 'open', '#dc2626'],
            ['PHD-01', 'PHP Dasar', 'Sintaks PHP, form, array, function, dan logika dasar.', 250000, 30, 5, 'open', '#6366f1'],
            ['PY-01', 'Python Fundamental', 'Dasar Python untuk scripting dan analisis data sederhana.', 275000, 25, 18, 'open', '#0ea5e9'],
        ];

        Course::withoutEvents(function () use ($items) {
            foreach ($items as [$code, $name, $desc, $fee, $quota, $offset, $status, $color]) {
                $course = Course::firstOrCreate(
                    ['code' => $code],
                    [
                        'name' => $name,
                        'description' => $desc,
                        'fee' => $fee,
                        'quota' => $quota,
                        'start_date' => now()->addDays($offset)->toDateString(),
                        'status' => $status,
                    ]
                );

                if (! $course->description) {
                    $course->description = $desc;
                }

                if (! $course->cover || ! $course->icon) {
                    $slug = Str::slug($code);

                    $this->write('covers', "{$slug}.svg", $this->coverSvg($name, $color));
                    $this->write('icons', "{$slug}.svg", $this->iconSvg($name, $color));

                    $course->cover = "{$slug}.svg";
                    $course->icon = "{$slug}.svg";
                }

                $course->save();
            }
        });
    }

    private function write(string $folder, string $file, string $content): void
    {
        $dir = public_path('uploads/courses/' . $folder);

        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        File::put($dir . '/' . $file, $content);
    }

    private function coverSvg(string $title, string $color): string
    {
        $t = htmlspecialchars($title, ENT_XML1 | ENT_QUOTES);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 450">
  <defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
    <stop offset="0" stop-color="{$color}"/><stop offset="1" stop-color="#0f172a"/></linearGradient></defs>
  <rect width="800" height="450" fill="url(#g)"/>
  <circle cx="680" cy="90" r="120" fill="#ffffff" fill-opacity="0.08"/>
  <circle cx="120" cy="400" r="90" fill="#ffffff" fill-opacity="0.06"/>
  <text x="50" y="230" font-family="Arial, sans-serif" font-size="44" font-weight="700" fill="#ffffff">{$t}</text>
  <text x="50" y="282" font-family="Arial, sans-serif" font-size="24" fill="#ffffff" fill-opacity="0.8">KursusKu</text>
</svg>
SVG;
    }

    private function iconSvg(string $title, string $color): string
    {
        $letters = htmlspecialchars(Str::upper(Str::substr($title, 0, 2)), ENT_XML1 | ENT_QUOTES);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128">
  <circle cx="64" cy="64" r="64" fill="{$color}"/>
  <text x="64" y="82" text-anchor="middle" font-family="Arial, sans-serif" font-size="52" font-weight="700" fill="#ffffff">{$letters}</text>
</svg>
SVG;
    }
}
