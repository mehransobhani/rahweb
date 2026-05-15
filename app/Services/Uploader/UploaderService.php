<?php

namespace App\Services\Uploader;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class UploaderService implements UploaderServiceInterface
{
    public function upload(UploadedFile $file, string $directory ,string $disk = 'public'): string
    {
        $fileName = $this->generateUniqueFileName($file);
        $path = $file->storeAs($directory, $fileName, $disk);
        if (!$path) {
            throw new \Exception('خطا در آپلود فایل');
        }
        return $path;
    }

    private function generateUniqueFileName(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeName = Str::slug($originalName);

        return time() . '_' . $safeName . '_' . Str::random(6) . '.' . $extension;
    }
}
