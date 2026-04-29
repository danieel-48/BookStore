<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'admin@bookstore.test',
        ], [
            'name' => 'BookStore Admin',
            'password' => Hash::make('admin123'),
            'role' => 'ADMIN',
        ]);

        User::query()->updateOrCreate([
            'email' => 'employee@bookstore.test',
        ], [
            'name' => 'BookStore Employee',
            'password' => Hash::make('employee123'),
            'role' => 'EMPLOYEE',
        ]);
    }
}
