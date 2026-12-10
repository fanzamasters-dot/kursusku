<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Support\ParticipantPhoto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $participants = Participant::query()
            ->withCount('enrollments')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact('participants', 'search'));
    }

    public function create()
    {
        return view('participants.create', ['participant' => new Participant()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $participant = new Participant();
        $participant->fill([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'phone' => $data['phone'] ?? null,
        ]);

        if ($request->hasFile('photo')) {
            $participant->photo = ParticipantPhoto::store($request->file('photo'));
        }

        $participant->save();

        return to_route('participants.index')
            ->with('success', 'Participant berhasil ditambahkan.');
    }

    public function show(Participant $participant)
    {
        $enrollments = $participant->enrollments()->with('course')->latest()->get();

        return view('participants.show', compact('participant', 'enrollments'));
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate($this->rules($participant), $this->messages());

        $participant->fill([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'phone' => $data['phone'] ?? null,
        ]);

        // Foto diganti -> foto lama dihapus, foto baru tampil
        if ($request->hasFile('photo')) {
            $participant->photo = ParticipantPhoto::store($request->file('photo'), $participant->photo);
        }

        $participant->save();

        return to_route('participants.show', $participant)
            ->with('success', 'Participant berhasil diperbarui.');
    }

    // Hanya Admin (dibatasi di routes/web.php)
    public function destroy(Participant $participant)
    {
        ParticipantPhoto::delete($participant->photo);
        $participant->delete(); // enrollment terkait ikut terhapus (cascade)

        return to_route('participants.index')
            ->with('success', 'Participant berhasil dihapus.');
    }

    private function rules(?Participant $participant = null): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => [
                'required', 'email', 'max:120',
                Rule::unique('participants', 'email')->ignore($participant?->id),
            ],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'email.unique' => 'Email sudah dipakai participant lain.',
            'phone.regex' => 'No. HP hanya boleh angka, +, - atau spasi (8-20 karakter).',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
