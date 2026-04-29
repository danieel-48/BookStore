<?php

namespace App\Application\Clients\DTO;

final class ClientResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $email,
        public readonly ?string $phone,
    ) {
    }

    public static function fromArray(array $client): self
    {
        return new self(
            id: (int) ($client['id'] ?? $client['id_client']),
            name: (string) $client['name'],
            email: $client['email'] ?? null,
            phone: isset($client['phone']) ? (string) $client['phone'] : null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ];
    }
}
