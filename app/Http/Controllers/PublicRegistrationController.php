<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Support\ParticipantPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PublicRegistrationController extends Controller
{
    // Halaman pendaftaran publik (tanpa login)
    public function create(Request $request)
    {
        $courses = Course::whereIn('status', ['open', 'closed'])
            ->orderBy('name')
            ->get();

        $selectedId = old('course_id', $request->query('course'));
        $notice = null;

        if ($selectedId) {
            $chosen = $courses->firstWhere('id', (int) $selectedId);

            if ($chosen && $chosen->status === 'closed') {
                $notice = "Pendaftaran untuk course {$chosen->name} sudah ditutup.";
                $selectedId = null;
            }
        }

        return view('registration.create', compact('courses', 'selectedId', 'notice'));
    }

    public function store(Request $request)
    {
        // Validasi di SERVER (bukan hanya atribut required pada HTML)
        $data = $request->validate(
            [
                'course_id' => [
                    'required',
                    Rule::exists('courses', 'id')->where('status', 'open'), // closed/draft ditolak
                ],
                'name' => ['required', 'string', 'min:3', 'max:100'],
                'email' => ['required', 'email', 'max:120'],
                'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
                'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'course_id.required' => 'Silakan pilih course.',
                'course_id.exists' => 'Course tidak tersedia atau pendaftaran sudah ditutup.',
                'name.required' => 'Nama wajib diisi.',
                'name.min' => 'Nama minimal 3 karakter.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'phone.required' => 'No. HP wajib diisi.',
                'phone.regex' => 'No. HP hanya boleh angka, +, - atau spasi (8-20 karakter).',
                'photo.image' => 'File harus berupa gambar.',
                'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
                'photo.max' => 'Ukuran foto maksimal 2 MB.',
            ]
        );

        $email = strtolower(trim($data['email']));
        $participant = Participant::where('email', $email)->first();

        // Participant yang sama tidak boleh mendaftar course yang sama dua kali
        if ($participant && Enrollment::where('participant_id', $participant->id)
                ->where('course_id', $data['course_id'])->exists()) {
            return back()
                ->withErrors(['course_id' => 'Participant ini sudah terdaftar pada course tersebut.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $data, $email, &$participant) {
            if (! $participant) {
                // Email baru -> Participant baru dibuat
                $participant = Participant::create([
                    'name' => $data['name'],
                    'email' => $email,
                    'phone' => $data['phone'],
                ]);
            } elseif (! $participant->phone) {
                // Email lama -> Participant lama dipakai (nama/data lama tidak ditimpa)
                $participant->phone = $data['phone'];
            }

            if ($request->hasFile('photo')) {
                $participant->photo = ParticipantPhoto::store($request->file('photo'), $participant->photo);
            }

            $participant->save();

            Enrollment::create([
                'participant_id' => $participant->id,
                'course_id' => $data['course_id'],
                'status' => 'registered',
            ]);
        });

        $course = Course::find($data['course_id']);

        return redirect()->route('registration.create')
            ->with('success', "Pendaftaran berhasil! {$participant->name} terdaftar pada course {$course->name}.");
    }
}
