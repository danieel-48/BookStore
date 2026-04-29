<?php

namespace App\Http\Controllers\Api;

use App\Application\Clients\DTO\ClientResponseDTO;
use App\Application\Clients\DTO\SaveClientDTO;
use App\Application\Clients\UseCases\CreateClientUseCase;
use App\Application\Clients\UseCases\DeleteClientUseCase;
use App\Application\Clients\UseCases\ListClientsUseCase;
use App\Application\Clients\UseCases\ShowClientUseCase;
use App\Application\Clients\UseCases\UpdateClientUseCase;
use App\Http\Requests\Clients\ClientRequest;
use Illuminate\Http\JsonResponse;

class ClientController extends ApiController
{
    public function __construct(
        private readonly ListClientsUseCase $listClients,
        private readonly ShowClientUseCase $showClient,
        private readonly CreateClientUseCase $createClient,
        private readonly UpdateClientUseCase $updateClient,
        private readonly DeleteClientUseCase $deleteClient,
    ) {
    }

    public function index(): JsonResponse
    {
        return $this->success('Clients retrieved successfully.', array_map(
            fn (array $client): array => ClientResponseDTO::fromArray($client)->toArray(),
            $this->listClients->execute(),
        ));
    }

    public function store(ClientRequest $request): JsonResponse
    {
        $dto = new SaveClientDTO(
            name: $request->string('name')->toString(),
            email: $request->input('email'),
            phone: $request->input('phone'),
        );

        return $this->success('Client created successfully.', ClientResponseDTO::fromArray($this->createClient->execute($dto))->toArray(), 201);
    }

    public function show(int $client): JsonResponse
    {
        $found = $this->showClient->execute($client);

        if (! $found) {
            return $this->error('Client not found.', 404);
        }

        return $this->success('Client retrieved successfully.', ClientResponseDTO::fromArray($found)->toArray());
    }

    public function update(ClientRequest $request, int $client): JsonResponse
    {
        $dto = new SaveClientDTO(
            name: $request->string('name')->toString(),
            email: $request->input('email'),
            phone: $request->input('phone'),
        );

        $updated = $this->updateClient->execute($client, $dto);

        if (! $updated) {
            return $this->error('Client not found.', 404);
        }

        return $this->success('Client updated successfully.', ClientResponseDTO::fromArray($updated)->toArray());
    }

    public function destroy(int $client): JsonResponse
    {
        if (! $this->deleteClient->execute($client)) {
            return $this->error('Client not found.', 404);
        }

        return $this->success('Client deleted successfully.');
    }
}
