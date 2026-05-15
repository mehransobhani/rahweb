<?php

namespace App\DTOs;

use Illuminate\Http\UploadedFile;

class StoreTicketDto
{
    public function __construct(
        public int          $user_id,
        public string       $title,
        public string       $description,
        public UploadedFile $file,
    )
    {
    }
}
