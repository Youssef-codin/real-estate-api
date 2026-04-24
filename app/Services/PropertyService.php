<?php
namespace App\Services;

use App\Models\Property;

class PropertyService
{
    public function getAll(int $page = 10)
    {
        return Property::with(["images", "agent"])->latest()->paginate($page);
    }

    public function search(array $filters, int $page = 10)
    {
        $query = Property::query();

        //  keyword search
        if (! empty($filters['keyword'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', '%' . $filters['keyword'] . '%')
                    ->orWhere('description', 'like', '%' . $filters['keyword'] . '%');
            });
        }

        //  location
        if (! empty($filters['city'])) {
            $query->where('city', $filters['city']);
        }

        if (! empty($filters['country'])) {
            $query->where('country', $filters['country']);
        }

        //  price range
        if (! empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (! empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        //  type
        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        //  property type
        if (! empty($filters['property_type'])) {
            $query->where('property_type', $filters['property_type']);
        }

        //  sorting
        if (! empty($filters['sort_by'])) {
            switch ($filters['sort_by']) {
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        return $query->paginate($page);
    }

    public function create(array $data)
    {
        //! notes
        // transaction
        // create property
        // must create property images
        // error rollback if not commit
        $property = Property::create($data);

        return $property;

    }

    public function find(int $id)
    {
        $property = Property::with(["images", "agent"])->find($id);

        if (! $property) {
            throw new \App\Exceptions\AppException('Property not found', 404);
        }

        return $property;
    }

    public function update(int $id, array $data)
    {
        $property = Property::find($id);

        if (! $property) {
            throw new \App\Exceptions\AppException('Property not found', 404);
        }

        $property->update($data);
        return $property;
    }

    public function destory(int $id)
    {

        $property = Property::find($id);

        if (! $property) {
            throw new \App\Exceptions\AppException('Property not found to delete', 404);
        }

        $property->delete();
        return $property;
    }

    public function restore(int $id)
    {

        $property = Property::withTrashed()->find($id);

        if (! $property) {
            throw new \App\Exceptions\AppException('Property not found to delete', 404);
        }
        $property->restore();
        return $property;

    }

    public function forceDelete(int $id)
    {

        $property = Property::withTrashed()->find($id);
        if (! $property) {
            throw new \App\Exceptions\AppException('Property not found to delete', 404);
        }
        //  CHECK IF inquires state pending or visit not pending or approvied with visted date in future
        // remove all image of these property

        $property->forceDelete();

        return $property;

    }
}
