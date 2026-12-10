<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ---- Counter dasar (query database) ----
        $counters = [
            'Total Course' => Course::count(),
            'Course Open'  => Course::where('status', 'open')->count(),
            'Participant'  => Participant::count(),
            'Enrollment'   => Enrollment::count(),
        ];

        // ---- Grafik 2: trend enrollment 6 bulan terakhir (group by bulan) ----
        $perMonth = Enrollment::query()
            ->where('created_at', '>=', now()->startOfMonth()->subMonths(5))
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $trend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);
            $trend[$month->locale('id')->translatedFormat('M Y')] = (int) ($perMonth[$month->format('Y-m')] ?? 0);
        }

        // ---- Grafik 1: enrollment per course (8 teratas) ----
        $perCourse = Course::query()
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->orderBy('name')
            ->take(8)
            ->get();

        // ---- KPI tambahan ----
        $totalEnrollment = Enrollment::count();
        $totalCourse = Course::count();
        $totalQuota = (int) Course::sum('quota');
        $topCourse = $perCourse->first();

        $kpi = [
            'thisMonth' => (int) ($perMonth[now()->format('Y-m')] ?? 0),
            'topCourse' => ($topCourse && $topCourse->enrollments_count > 0) ? $topCourse->name : '-',
            'topCount'  => $topCourse?->enrollments_count ?? 0,
            'average'   => $totalCourse > 0 ? round($totalEnrollment / $totalCourse, 1) : 0,
            'quotaUse'  => $totalQuota > 0 ? round($totalEnrollment / $totalQuota * 100, 1) : 0,
        ];

        // ---- Course open dengan keterisian >= 80% ----
        $nearlyFull = Course::where('status', 'open')
            ->withCount('enrollments')
            ->get()
            ->filter(fn ($c) => $c->quota > 0 && ($c->enrollments_count / $c->quota) >= 0.8)
            ->sortByDesc(fn ($c) => $c->enrollments_count / $c->quota)
            ->values();

        return view('dashboard', compact('user', 'counters', 'kpi', 'perCourse', 'trend', 'nearlyFull'));
    }
}
