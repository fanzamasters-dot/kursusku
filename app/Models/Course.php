<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'cover',
        'icon',
        'video',
        'fee',
        'quota',
        'start_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
        ];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Participant::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }

    // $course->cover_url : cover course atau cover bawaan jika belum diupload
    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => $this->cover
            ? asset('uploads/courses/covers/' . $this->cover)
            : asset('images/default-cover.svg'));
    }

    // $course->icon_url : icon course atau icon bawaan
    protected function iconUrl(): Attribute
    {
        return Attribute::get(fn () => $this->icon
            ? asset('uploads/courses/icons/' . $this->icon)
            : asset('images/default-icon.svg'));
    }

    // $course->video_url : null jika belum ada video
    protected function videoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->video
            ? asset('uploads/courses/videos/' . $this->video)
            : null);
    }
}
