<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Property\StorePropertyRequest;
use App\Services\PropertyService;


class PropertyController extends Controller
{
       protected $service;

    public function __construct(PropertyService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $data = $this->service->getAll();
        return response()->json([
            'success' => true,
            'message' => 'Properties fetched',
            'data' => $data
        ]);
    }

    public function store(StorePropertyRequest $request)
    {
        $data = $this->service->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Property created',
            'data' => $data
        ], 201);
    }

    public function show($id)
    {
        $data = $this->service->find($id);

        return response()->json([
            'success' => true,
            'message' => 'Property fetched',
            'data' => $data
        ]);
    }
}
