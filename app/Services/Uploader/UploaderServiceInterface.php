<?php

namespace App\Services\Uploader;

use Illuminate\Http\UploadedFile;

interface UploaderServiceInterface
{
    public function upload(UploadedFile $file, string $directory ,string $disk = 'public'): string;
}
