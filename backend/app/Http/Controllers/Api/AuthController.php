<?php

namespace App\Http\Controllers\Api;

use App\Application\Auth\DTO\LoginDTO;
use App\Application\Auth\UseCases\GetAuthenticatedUserUseCase;
use App\Application\Auth\UseCases\LoginUseCase;
use App\Application\Auth\UseCases\LogoutUseCase;
use App\Application\Users\DTO\UserResponseDTO;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;

class AuthController extends ApiController
{
    public function __construct(
        private readonly LoginUseCase $loginUseCase,
        private readonly GetAuthenticatedUserUseCase $getAuthenticatedUser,
        private readonly LogoutUseCase $logoutUseCase,
    ) {
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $dto = new LoginDTO(
            email: $request->string('email')->toString(),
            password: $request->string('password')->toString(),
        );

        $token = $this->loginUseCase->execute($dto);

        if (! $token) {
            return $this->error('Invalid credentials.', 401);
        }

        return $this->success('Authenticated successfully.', [
            'token' => $token,
            'user' => $this->userPayload($this->getAuthenticatedUser->execute()),
        ]);
    }

    public function me(): JsonResponse
    {
        return $this->success('Authenticated user.', $this->userPayload($this->getAuthenticatedUser->execute()));
    }

    public function logout(): JsonResponse
    {
        $this->logoutUseCase->execute();

        return $this->success('Logged out successfully.');
    }

    private function userPayload(?array $user): ?array
    {
        if (! $user) {
            return null;
        }

        return UserResponseDTO::fromArray($user)->toArray();
    }
}
