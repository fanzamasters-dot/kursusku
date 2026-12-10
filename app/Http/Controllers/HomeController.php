<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;

class HomeController extends Controller
{
    public function index()
    {
        $siteName = 'KursusKu';

        // Kursus pilihan diambil dari database (cover + icon)
        $featured = Course::where('status', 'open')
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'Total Course' => Course::count(),
            'Course Open'  => Course::where('status', 'open')->count(),
            'Participant'  => Participant::count(),
            'Enrollment'   => Enrollment::count(),
        ];

        return view('home', compact('siteName', 'featured', 'stats'));
    }
}
