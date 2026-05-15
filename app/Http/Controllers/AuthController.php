<?php

namespace App\Http\Controllers;

use App\DTOs\LoginDto;
use App\DTOs\RegisterDto;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\Auth\AuthServiceInterface;

class AuthController extends Controller
{
    public function __construct(
        private AuthServiceInterface $authService
    )
    {
    }

    public function loginView()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        try {
            $dto = new LoginDto(...$request->validated());
            $user = $this->authService->login($dto);
            if ($user->isAdmin())
                return redirect()->route('admin.ticket.index');
            else
                return redirect()->route('ticket.index');
        } catch (\Exception $exception) {
            return back()->withErrors(["result" => $exception->getMessage()]);
        }
    }

    public function registerView()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        try {
            $dto = new RegisterDto(...$request->validated());
            $user = $this->authService->register($dto);
            if ($user->isAdmin())
                return redirect()->route('admin.ticket.index');
            else
                return redirect()->route('ticket.index');

        } catch (\Exception $exception) {
            return back()->withErrors(["result" => $exception->getMessage()]);
        }
    }
}
