<?php

namespace App\Application\Auth\UseCases;

use App\Domain\Auth\Services\TokenAuthServiceInterface;

final class LogoutUseCase
{
    public function __construct(private readonly TokenAuthServiceInterface $tokenAuth)
    {
    }

    public function execute(): void
    {
        $this->tokenAuth->logout();
    }
}