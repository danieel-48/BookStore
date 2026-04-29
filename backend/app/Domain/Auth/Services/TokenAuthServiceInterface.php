<?php

namespace App\Domain\Auth\Services;

interface TokenAuthServiceInterface
{
    public function attempt(string $email, string $password): ?string;

    public function currentUser(): ?array;

    public function logout(): void;
}
