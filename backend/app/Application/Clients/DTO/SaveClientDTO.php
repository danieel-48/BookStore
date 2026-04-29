<?php

namespace App\Application\Clients\DTO;

final class SaveClientDTO
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $email,
        public readonly ?string $phone,
    ) {
    }
}
