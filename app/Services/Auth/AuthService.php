<?php

namespace App\Services\Auth;

use App\DTOs\LoginDto;
use App\DTOs\RegisterDto;
use App\Repositories\User\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class AuthService implements AuthServiceInterface
{
    public function __construct
    (
        private UserRepositoryInterface $userRepository
    )
    {
    }

    public function login(LoginDto $dto): mixed
    {
        $user = $this->userRepository->findByMobile($dto->mobile);
        if (!$user || !Hash::check($dto->password, $user->password)) {
            throw new BadRequestHttpException("نام کاربری یا کلمه عبور صحیح نمیباشد");
        }
        Auth::login($user);
        session()->regenerate();
        return $user;
    }

    public function register(RegisterDto $dto): mixed
    {

        $user = $this->userRepository->findByMobile($dto->mobile);

        if ($user)
            throw new BadRequestHttpException("کاربر با این شماره همراه قبلاً ثبت‌نام کرده است");
        $user = $this->userRepository->create([
            "mobile" => $dto->mobile,
            "password" => Hash::make($dto->password),
            "name" => $dto->name,
        ]);
        Auth::login($user);
        session()->regenerate();
        return $user;
    }
}
