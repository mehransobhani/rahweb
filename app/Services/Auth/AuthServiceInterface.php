<?php

namespace App\Services\Auth;

use App\DTOs\LoginDto;
use App\DTOs\RegisterDto;

interface AuthServiceInterface
{
    public function login(LoginDto $dto): mixed;

    public function register(RegisterDto $dto): mixed;

}
