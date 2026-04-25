<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PropertyImage\StorePropertyImageRequest;
use App\Http\Responses\ApiResponse;
use App\Services\PropertyImageService;
use Illuminate\Http\JsonResponse;

class PropertyImageController extends Controller
{

    public function __construct(protected PropertyImageService $service)
    {}

    public function index(int $propertyId): JsonResponse
    {
        $images = $this->service->getByProperty($propertyId);

         return ApiResponse::success($images, 'Images Fetched', 201);

    }

    // Upload images
    public function store(StorePropertyImageRequest $request): JsonResponse
    {
        $images = $this->service->upload(
            $request->property_id,
            $request->file('images')
        );

        return ApiResponse::success($images, 'Images uploaded', 201);

    }

    // Delete image
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Image deleted',
        ]);
    }

    // Set primary
    public function setPrimary(int $id): JsonResponse
    {
        $image = $this->service->setPrimary($id);

        return ApiResponse::success($image, 'Primary image updated', 201);

    }
}
