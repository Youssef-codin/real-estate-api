<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Property\StorePropertyRequest;
use App\Http\Requests\Property\StorePropertyWithImagesRequest;
use App\Http\Requests\Property\UpdatePropertyRequest;
use App\Http\Responses\ApiResponse;
use App\Services\PropertyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyController extends Controller
{

    public function __construct(protected PropertyService $service)
    {}

    public function index(): JsonResponse
    {
        $data = $this->service->getAll();
        return ApiResponse::success($data, 'Properties fetched', 201);

    }

    public function search(Request $request): JsonResponse
    {
        $data = $this->service->search($request->all());
        return ApiResponse::success($data, 'Search results', 201);

    }
    public function store(StorePropertyRequest $request): JsonResponse
    {
        $data = $this->service->create($request->validated());
        return ApiResponse::success($data, 'Property created', 201);

    }
    public function storeWithImages(StorePropertyWithImagesRequest $request)
    {
        $data = $this->service->storePropertyWithImages($request->validated(),
            $request->file('images'));
        return ApiResponse::success($data, 'Property created', 201);

    }

    public function show(int $id): JsonResponse
    {
        $data = $this->service->find($id);
        return ApiResponse::success($data, 'Property fetched', 201);

    }
    public function update(UpdatePropertyRequest $request, int $id): JsonResponse
    {
        $data = $this->service->update($id, $request->validated());
        return ApiResponse::success($data, 'Property updated successfully', 201);

    }

    public function destory(int $id): JsonResponse
    {
        $data = $this->service->destory($id);
        return ApiResponse::success($data, 'Property Deleted', 201);

    }
    public function restore(int $id): JsonResponse
    {

        $data = $this->service->restore($id);
        return ApiResponse::success($data, 'Property Restored', 201);

    }

    public function forceDelete(int $id): JsonResponse
    {
        $data = $this->service->forceDelete($id);
        return ApiResponse::success($data, 'Property Deleted parmently', 201);

    }
}
