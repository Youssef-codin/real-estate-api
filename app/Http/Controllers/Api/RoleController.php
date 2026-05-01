<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Role\StoreRoleRequest;
use App\Http\Requests\Role\UpdateRoleRequest;
use App\Http\Responses\ApiResponse;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;

class RoleController extends Controller
{
    public function __construct(protected RoleService $service) {}

    public function index(): JsonResponse
    {
        $data = $this->service->getAll();
        return ApiResponse::success($data, 'Roles fetched');
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        $data = $this->service->create($request->validated());
        return ApiResponse::success($data, 'Role created', 201);
    }

    public function show(int $id): JsonResponse
    {
        $data = $this->service->find($id);
        return ApiResponse::success($data, 'Role fetched');
    }

    public function update(UpdateRoleRequest $request, int $id): JsonResponse
    {
        $data = $this->service->update($id, $request->validated());
        return ApiResponse::success($data, 'Role updated');
    }

    public function destroy(int $id): JsonResponse
    {
        $data = $this->service->destroy($id);
        return ApiResponse::success($data, 'Role deleted');
    }
}