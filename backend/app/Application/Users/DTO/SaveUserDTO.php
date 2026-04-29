<?php

namespace App\Application\Users\DTO;

final class SaveUserDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly ?string $password,
        public readonly string $role,
    ) {
    }
}
