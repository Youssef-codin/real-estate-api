<?php

namespace App\Services;

use App\Models\Property;

class PropertyService
{
    public function getAll()
    {
        return Property::latest()->get();
    }

    public function create(array $data)
    {
        return Property::create($data);
    }

    public function find($id)
    {
        $property = Property::find($id);

        if (!$property) {
            throw new \App\Exceptions\AppException('Property not found', 404);
        }

        return $property;
    }
}
