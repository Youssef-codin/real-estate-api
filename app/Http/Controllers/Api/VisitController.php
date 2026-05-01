<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Visit\StoreVisitRequest;
use App\Http\Requests\Visit\UpdateVisitRequest;
use App\Http\Responses\ApiResponse;
use App\Services\VisitService;
use Illuminate\Http\JsonResponse;

class VisitController extends Controller
{
    public function __construct(protected VisitService $service){}

    public function index(): JsonResponse
    {
        $data = $this->service->getAll();
        return ApiResponse::success($data, 'Visits fetched', 201);
    }

    public function store(StoreVisitRequest $request): JsonResponse
    {
        $data = $this->service->create($request->validated());
        return ApiResponse::success($data, 'Visit requested', 201);
    }

    public function show(int $id): JsonResponse
    {
        $data = $this->service->find($id);
        return ApiResponse::success($data, 'Visit fetched', 201);
    }

    public function update(UpdateVisitRequest $request, int $id): JsonResponse
    {
        $data = $this->service->update($id, $request->validated());
        return ApiResponse::success($data, 'Visit updated successfully', 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $data = $this->service->delete($id);
        return ApiResponse::success($data, 'Visit deleted', 201);
    }

    public function myVisits(): JsonResponse
    {
        $data = $this->service->getMyVisits();
        return ApiResponse::success($data, 'My visits fetched', 201);
    }

    public function approve(UpdateVisitRequest $request, int $id): JsonResponse
    {
        $data = $this->service->approve($id, $request->validated());
        return ApiResponse::success($data, 'Visit approved', 201);
    }

    public function reject(UpdateVisitRequest $request, int $id): JsonResponse
    {
        $data = $this->service->reject($id, $request->validated());
        return ApiResponse::success($data, 'Visit rejected', 201);
    }

    public function propose(UpdateVisitRequest $request, int $id): JsonResponse
    {
        $data = $this->service->propose($id, $request->validated());
        return ApiResponse::success($data, 'Alternative time proposed', 201);
    }

    public function complete(int $id): JsonResponse
    {
        $data = $this->service->complete($id);
        return ApiResponse::success($data, 'Visit completed', 201);
    }

    public function cancel(int $id): JsonResponse
    {
        $data = $this->service->cancel($id);
        return ApiResponse::success($data, 'Visit cancelled', 201);
    }
}