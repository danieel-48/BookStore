<?php

namespace App\Domain\Users\Services;

interface PasswordHasherInterface
{
    public function hash(string $plainText): string;
}
