<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Responses\ApiResponse;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(protected UserService $service) {}

    public function index(): JsonResponse
    {
        $data = $this->service->getAll();
        return ApiResponse::success($data, 'Users fetched');
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $data = $this->service->create($request->validated());
        return ApiResponse::success($data, 'User created', 201);
    }

    public function show(int $id): JsonResponse
    {
        $data = $this->service->find($id);
        return ApiResponse::success($data, 'User fetched');
    }

    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        $data = $this->service->update($id, $request->validated());
        return ApiResponse::success($data, 'User updated');
    }

    public function destroy(int $id): JsonResponse
    {
        $data = $this->service->destroy($id);
        return ApiResponse::success($data, 'User deleted');
    }
}