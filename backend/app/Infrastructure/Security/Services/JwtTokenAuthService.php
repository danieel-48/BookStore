<?php

namespace App\Infrastructure\Security\Services;

use App\Domain\Auth\Services\TokenAuthServiceInterface;
use Illuminate\Support\Facades\Auth;

final class JwtTokenAuthService implements TokenAuthServiceInterface
{
    public function attempt(string $email, string $password): ?string
    {
        $token = Auth::guard('api')->attempt([
            'email' => $email,
            'password' => $password,
        ]);

        return $token ?: null;
    }

    public function currentUser(): ?array
    {
        return Auth::guard('api')->user()?->toArray();
    }

    public function logout(): void
    {
        Auth::guard('api')->logout();
    }
}
