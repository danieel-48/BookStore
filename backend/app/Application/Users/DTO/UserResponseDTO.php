<?php

namespace App\Application\Users\DTO;

use App\Models\User;

final class UserResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $role,
    ) {
    }

    public static function fromArray(array $user): self
    {
        return new self(
            id: (int) ($user['id'] ?? $user['id_user']),
            name: (string) $user['name'],
            email: (string) $user['email'],
            role: (string) $user['role'],
        );
    }

    public static function fromModel(User $user): self
    {
        return new self(
            id: (int) $user->id,
            name: (string) $user->name,
            email: (string) $user->email,
            role: (string) $user->role,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ];
    }
}
