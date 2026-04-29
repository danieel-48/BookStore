<?php

namespace App\Infrastructure\Security\Services;

use App\Domain\Users\Services\PasswordHasherInterface;
use Illuminate\Support\Facades\Hash;

final class BcryptPasswordHasher implements PasswordHasherInterface
{
    public function hash(string $plainText): string
    {
        return Hash::make($plainText);
    }
}
