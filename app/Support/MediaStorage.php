<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaStorage
{
    public static function diskName(): string
    {
        $configured = (string) config('filesystems.default', 'public');

        return $configured === 'local' ? 'public' : $configured;
    }

    public static function disk(): Filesystem
    {
        return Storage::disk(self::diskName());
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        $path = self::disk()->putFile($directory, $file, ['visibility' => 'public']);

        if ($path === false) {
            throw new \RuntimeException("Gagal menyimpan berkas ke disk " . self::diskName());
        }

        return $path;
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return self::disk()->url(ltrim($path, '/'));
    }

    public static function deleteIfManaged(?string $path, array $prefixes = ['menus/', 'categories/', 'bukti-bayar/']): void
    {
        if (blank($path)) {
            return;
        }

        foreach ($prefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                self::disk()->delete($path);
                return;
            }
        }
    }
}
