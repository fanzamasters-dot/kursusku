<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Support\MediaStorage;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // field upload => folder penyimpanan
    private const MEDIA = [
        'cover' => 'courses/covers',
        'icon'  => 'courses/icons',
        'video' => 'courses/videos',
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));
        $allowedStatuses = ['open', 'closed', 'draft'];

        $courses = Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, $allowedStatuses, true),
                fn ($query) => $query->where('status', $status)
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $courses->appends(['partial' => null]);

        if ($request->boolean('partial')) {
            return view('courses._results', compact('courses'));
        }

        return view('courses.index', compact('courses', 'search', 'status'));
    }

    public function create()
    {
        $course = new Course(['fee' => 0, 'quota' => 20, 'status' => 'draft']);

        return view('courses.create', compact('course'));
    }

    public function store(StoreCourseRequest $request)
    {
        $data = $this->withUploads($request, $request->safe()->except(array_keys(self::MEDIA)));

        Course::create($data);

        return to_route('courses.index')
            ->with('success', 'Course berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        $course->loadCount('enrollments');

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $data = $this->withUploads($request, $request->safe()->except(array_keys(self::MEDIA)), $course);

        $course->update($data);

        return to_route('courses.show', $course)
            ->with('success', 'Course berhasil diperbarui.');
    }

    // Hanya Admin (dibatasi di routes/web.php)
    public function destroy(Course $course)
    {
        foreach (self::MEDIA as $field => $folder) {
            MediaStorage::delete($folder, $course->{$field});
        }

        $course->delete();

        return to_route('courses.index')
            ->with('success', 'Course berhasil dihapus.');
    }

    // Simpan file cover/icon/video yang diupload; file lama diganti
    private function withUploads(Request $request, array $data, ?Course $course = null): array
    {
        foreach (self::MEDIA as $field => $folder) {
            if ($request->hasFile($field)) {
                $data[$field] = MediaStorage::store(
                    $request->file($field),
                    $folder,
                    $course?->{$field}
                );
            }
        }

        return $data;
    }
}
