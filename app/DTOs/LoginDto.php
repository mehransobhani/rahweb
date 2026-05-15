<?php

namespace App\DTOs;

class LoginDto
{
    public function __construct(
        public string    $mobile,
        public string $password,
    )
    {
    }
}
