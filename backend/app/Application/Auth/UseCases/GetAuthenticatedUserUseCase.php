<?php

namespace App\Application\Auth\UseCases;

use App\Domain\Auth\Services\TokenAuthServiceInterface;

final class GetAuthenticatedUserUseCase
{
    public function __construct(private readonly TokenAuthServiceInterface $tokenAuth)
    {
    }

    public function execute(): ?array
    {
        return $this->tokenAuth->currentUser();
    }
}