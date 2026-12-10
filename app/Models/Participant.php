<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo',
    ];

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }

    // $participant->photo_url : foto peserta, atau default avatar jika belum ada foto
    protected function photoUrl(): Attribute
    {
        return Attribute::get(function () {
            return $this->photo
                ? asset('uploads/participants/' . $this->photo)
                : asset('images/default-avatar.svg');
        });
    }
}
