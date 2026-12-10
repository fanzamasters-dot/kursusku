<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Simpan / hapus file upload di public/uploads/{folder}.
 * Contoh folder: courses/covers, courses/icons, courses/videos
 */
class MediaStorage
{
    public static function store(UploadedFile $file, string $folder, ?string $old = null): string
    {
        $dir = public_path('uploads/' . $folder);

        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $name = Str::uuid()->toString() . '.' . strtolower($file->extension());
        $file->move($dir, $name);

        self::delete($folder, $old); // file lama dihapus saat diganti

        return $name;
    }

    public static function delete(string $folder, ?string $filename): void
    {
        if ($filename) {
            File::delete(public_path('uploads/' . $folder . '/' . basename($filename)));
        }
    }
}
