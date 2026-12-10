<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Menyimpan foto Participant di public/uploads/participants
 * (tidak perlu "php artisan storage:link").
 */
class ParticipantPhoto
{
    public const DIR = 'uploads/participants';

    public static function store(UploadedFile $file, ?string $old = null): string
    {
        $dir = public_path(self::DIR);

        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $name = Str::uuid()->toString() . '.' . strtolower($file->extension());
        $file->move($dir, $name);

        self::delete($old); // foto lama dihapus saat diganti

        return $name;
    }

    public static function delete(?string $filename): void
    {
        if ($filename) {
            File::delete(public_path(self::DIR . '/' . basename($filename)));
        }
    }
}
