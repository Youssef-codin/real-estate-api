<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Services\FavoriteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{

    public function __construct(protected FavoriteService $service)
    {}

    // Add favorite
    public function store(Request $request): JsonResponse
    {
        $data = $this->service->add(
            auth()->id(),
            $request->property_id
        );
        return ApiResponse::success($data, "Added to favorites", 201);

    }

    // Remove favorite
    public function destroy($propertyId): JsonResponse
    {
        $this->service->remove(auth()->id(), $propertyId);
        return ApiResponse::success(null, "Removed from favorites", 201);

    }

    // Get user favorites
    public function index(): JsonResponse
    {
        $data = $this->service->getUserFavorites(auth()->id());
        return ApiResponse::success($data, "user favorites fetched", 201);

    }

    public function toggle(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
        ]);

        $result = $this->service->toggle(
            auth()->id(),
            $request->property_id
        );

        return ApiResponse::success([
            'status' => $result['status'],
        ], $result['message'], 201);

    }
}
