<?php

namespace App\Http\Controllers\Api;

use App\Application\Users\DTO\SaveUserDTO;
use App\Application\Users\DTO\UserResponseDTO;
use App\Application\Users\UseCases\CreateUserUseCase;
use App\Application\Users\UseCases\DeleteUserUseCase;
use App\Application\Users\UseCases\ListUsersUseCase;
use App\Application\Users\UseCases\ShowUserUseCase;
use App\Application\Users\UseCases\UpdateUserUseCase;
use App\Http\Requests\Users\UserRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends ApiController
{
    public function __construct(
        private readonly ListUsersUseCase $listUsers,
        private readonly ShowUserUseCase $showUser,
        private readonly CreateUserUseCase $createUser,
        private readonly UpdateUserUseCase $updateUser,
        private readonly DeleteUserUseCase $deleteUser,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));
        $paginated = $this->listUsers->execute($perPage);
        $paginated['data'] = array_map(
            fn (array $user): array => UserResponseDTO::fromArray($user)->toArray(),
            $paginated['data'] ?? [],
        );

        return $this->success('Users retrieved successfully.', $paginated);
    }

    public function store(UserRequest $request): JsonResponse
    {
        $dto = new SaveUserDTO(
            name: $request->string('name')->toString(),
            email: $request->string('email')->toString(),
            password: $request->input('password'),
            role: $request->string('role')->toString(),
        );

        return $this->success('User created successfully.', UserResponseDTO::fromArray($this->createUser->execute($dto))->toArray(), 201);
    }

    public function show(int $user): JsonResponse
    {
        $found = $this->showUser->execute($user);

        if (! $found) {
            return $this->error('User not found.', 404);
        }

        return $this->success('User retrieved successfully.', UserResponseDTO::fromArray($found)->toArray());
    }

    public function update(UserRequest $request, int $user): JsonResponse
    {
        $dto = new SaveUserDTO(
            name: $request->string('name')->toString(),
            email: $request->string('email')->toString(),
            password: $request->input('password'),
            role: $request->string('role')->toString(),
        );

        $updated = $this->updateUser->execute($user, $dto);

        if (! $updated) {
            return $this->error('User not found.', 404);
        }

        return $this->success('User updated successfully.', UserResponseDTO::fromArray($updated)->toArray());
    }

    public function destroy(int $user): JsonResponse
    {
        if (! $this->deleteUser->execute($user)) {
            return $this->error('User not found.', 404);
        }

        return $this->success('User deleted successfully.');
    }
}
