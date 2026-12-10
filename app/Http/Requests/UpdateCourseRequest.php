<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'code'        => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'code')->ignore($course),
            ],
            'name'        => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:5000'],
            'cover'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],  // 3 MB
            'icon'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],  // 1 MB
            'video'       => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:20480'], // 20 MB
            'fee'         => ['required', 'integer', 'min:0'],
            'quota'       => ['required', 'integer', 'between:1,500'],
            'start_date'  => ['required', 'date'],
            'status'      => ['required', 'in:draft,open,closed'],
        ];
    }

    public function messages(): array
    {
        return [
            'cover.image'    => 'Cover harus berupa gambar.',
            'cover.mimes'    => 'Cover harus berformat JPG, PNG, atau WebP.',
            'cover.max'      => 'Ukuran cover maksimal 3 MB.',
            'icon.image'     => 'Icon harus berupa gambar.',
            'icon.mimes'     => 'Icon harus berformat JPG, PNG, atau WebP.',
            'icon.max'       => 'Ukuran icon maksimal 1 MB.',
            'video.mimetypes' => 'Video harus berformat MP4 atau WebM.',
            'video.max'      => 'Ukuran video maksimal 20 MB.',
            'video.uploaded' => 'Video gagal diupload. Cek batas upload_max_filesize di php.ini.',
        ];
    }
}
