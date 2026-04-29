<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class ApiSecurityRulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_cannot_delete_client(): void
    {
        $employee = User::query()->create([
            'name' => 'Employee User',
            'email' => 'employee.security@test.com',
            'password' => 'secret123',
            'role' => 'EMPLOYEE',
        ]);

        $client = Client::query()->create([
            'name' => 'Client One',
            'email' => 'client.one@test.com',
            'phone' => '3001234567',
        ]);

        $token = JWTAuth::fromUser($employee);

        $response = $this
            ->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/v1/clients/'.$client->id);

        $response->assertStatus(403);
    }

    public function test_employee_cannot_delete_book(): void
    {
        $employee = User::query()->create([
            'name' => 'Employee User',
            'email' => 'employee.book@test.com',
            'password' => 'secret123',
            'role' => 'EMPLOYEE',
        ]);

        $book = Book::query()->create([
            'title' => 'API Security Book',
            'author' => 'Author One',
            'category' => 'Security',
            'price' => 25000,
            'stock' => 10,
        ]);

        $token = JWTAuth::fromUser($employee);

        $response = $this
            ->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/v1/books/'.$book->id);

        $response->assertStatus(403);
    }

    public function test_admin_can_delete_client_and_book(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin User',
            'email' => 'admin.security@test.com',
            'password' => 'secret123',
            'role' => 'ADMIN',
        ]);

        $client = Client::query()->create([
            'name' => 'Client Two',
            'email' => 'client.two@test.com',
            'phone' => '3007654321',
        ]);

        $book = Book::query()->create([
            'title' => 'Admin Delete Book',
            'author' => 'Author Two',
            'category' => 'General',
            'price' => 30000,
            'stock' => 5,
        ]);

        $token = JWTAuth::fromUser($admin);

        $this
            ->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/v1/clients/'.$client->id)
            ->assertStatus(200);

        $this
            ->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/v1/books/'.$book->id)
            ->assertStatus(200);
    }

    public function test_login_is_rate_limited_after_max_attempts(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/v1/auth/login', [
                'email' => 'limit@test.com',
                'password' => 'wrong-password',
            ])->assertStatus(401);
        }

        $this->postJson('/api/v1/auth/login', [
            'email' => 'limit@test.com',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }
}
