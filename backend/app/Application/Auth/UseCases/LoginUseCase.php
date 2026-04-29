<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\DTO\LoginDTO;
use App\Domain\Auth\Services\TokenAuthServiceInterface;

final class LoginUseCase
{
    public function __construct(private readonly TokenAuthServiceInterface $tokenAuth)
    {
    }

    public function execute(LoginDTO $dto): ?string
    {
        return $this->tokenAuth->attempt($dto->email, $dto->password);
    }
}
