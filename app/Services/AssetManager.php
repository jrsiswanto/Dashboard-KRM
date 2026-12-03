<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AssetManager
{
    /**
     * Unggah file ke public/assets dengan nama slug aman dan hapus file lama jika ada.
     */
    public static function replace(UploadedFile $file, ?string $oldFilename = null, string $prefix = ''): string
    {
        self::delete($oldFilename);

        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $ext = strtolower($file->getClientOriginalExtension());
        $filename = trim(implode('-', array_filter([time(), $prefix, $baseName ?: 'asset'])), '-') . '.' . $ext;

        $file->move(public_path('assets'), $filename);

        return $filename;
    }

    /**
     * Hapus file fisik dari public/assets secara aman.
     */
    public static function delete(?string $filename): void
    {
        if (! $filename) {
            return;
        }

        $path = public_path('assets/' . basename($filename));
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
