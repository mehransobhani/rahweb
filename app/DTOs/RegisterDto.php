<?php

namespace App\DTOs;

class RegisterDto
{
    public function __construct(
        public string    $mobile,
        public string    $name,
        public string $password,
    )
    {
    }
}
