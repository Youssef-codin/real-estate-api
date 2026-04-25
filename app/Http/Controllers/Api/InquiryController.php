<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inquiry\StoreInquiryRequest;
use App\Http\Requests\Inquiry\UpdateInquiryRequest;
use App\Http\Responses\ApiResponse;
use App\Services\InquiryService;
use Illuminate\Http\JsonResponse;

class InquiryController extends Controller
{
    public function __construct(protected InquiryService $service){}

    public function index(): JsonResponse
    {
        $data = $this->service->getAll();
        return ApiResponse::success($data, 'Inquiries fetched', 201);
    }

    public function store(StoreInquiryRequest $request): JsonResponse
    {
        $data = $this->service->create($request->validated());
        return ApiResponse::success($data, 'Inquiry created', 201);
    }

    public function show(int $id): JsonResponse
    {
        $data = $this->service->find($id);
        return ApiResponse::success($data, 'Inquiry fetched', 201);
    }

    public function update(UpdateInquiryRequest $request, int $id): JsonResponse
    {
        $data = $this->service->update($id, $request->validated());
        return ApiResponse::success($data, 'Inquiry updated successfully', 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $data = $this->service->delete($id);
        return ApiResponse::success($data, 'Inquiry deleted', 201);
    }

    public function myInquiries(): JsonResponse
    {
        $data = $this->service->getMyInquiries();
        return ApiResponse::success($data, 'My inquiries fetched', 201);
    }

    public function respond(UpdateInquiryRequest $request, int $id): JsonResponse
    {
        $data = $this->service->respond($id, $request->validated());
        return ApiResponse::success($data, 'Inquiry responded', 201);
    }
}