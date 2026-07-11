<?php

namespace App\Services;

use App\Repositories\Contracts\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Handle authentication for Web request.
     */
    public function webLogin(array $credentials, bool $remember = false): bool
    {
        if (Auth::attempt($credentials, $remember)) {
            request()->session()->regenerate();
            return true;
        }

        return false;
    }

    /**
     * Handle authentication for API request.
     */
    public function apiLogin(array $credentials): array
    {
        $user = $this->userRepository->findByEmail($credentials['email']);

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        // Generate Sanctum token
        $token = $user->createToken('api-token')->plainTextToken;

        // Return user with roles and token
        return [
            'user' => $user->load('roles'),
            'token' => $token,
        ];
    }

    /**
     * Handle user registration for API request.
     */
    public function apiRegister(array $data): array
    {
        $user = $this->userRepository->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Assign default 'user' role
        $this->userRepository->assignRole($user, 'user');

        // Generate Sanctum token
        $token = $user->createToken('api-token')->plainTextToken;

        return [
            'user' => $user->load('roles'),
            'token' => $token,
        ];
    }

    /**
     * Handle logout for Web request.
     */
    public function webLogout(): void
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    /**
     * Handle logout for API request.
     */
    public function apiLogout(User $user): void
    {
        // Revoke the token that was used to authenticate the request
        $user->currentAccessToken()->delete();
    }
}
