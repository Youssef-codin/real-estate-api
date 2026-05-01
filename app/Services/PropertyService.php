<?php
namespace App\Services;

use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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

        $property = Property::create($data);

        return $property;

    }

    public function storePropertyWithImages(array $data, $images)
    {
        try {

            DB::beginTransaction();

            $property = Property::create([

                'title'             => $data['title'],
                'description'       => $data['description'],
                'price'             => $data['price'],

                'type'              => $data['type'],
                'property_type'     => $data['property_type'],

                'bedrooms_count'    => $data['bedrooms_count'] ?? null,
                'bathrooms_count'   => $data['bathrooms_count'] ?? null,
                'area_size'         => $data['area_size'] ?? null,
                'floor_number'      => $data['floor_number'] ?? null,

                'payment_type'      => $data['payment_type'],
                'installment_years' => $data['installment_years'] ?? null,
                'down_payment'      => $data['down_payment'] ?? null,

                'owner_type'        => $data['owner_type'],
                'furnishing_status' => $data['furnishing_status'] ?? null,

                'address'           => $data['address'],
                'city'              => $data['city'],
                'country'           => $data['country'],

                'features'          => $data['features'] ?? null,

                'agent_id'          => auth()->id(),
            ]);

            // Upload Images
            if ($images && count($images)) {

                foreach ($images as $index => $image) {

                    $path = $image->store('properties', 'public');

                    $property->images()->create([
                        'image_url'  => $path,
                        'is_primary' => $index === 0, 
                    ]);
                }
            }

            DB::commit();

            return $property->load(['images', 'agent']);

        } catch (\Exception $e) {

            DB::rollBack();

            throw new \App\Exceptions\AppException(
                "Feild to create property " . $e->getMessage(),
                500
            );
        }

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
        try {

            DB::beginTransaction();

            $property = Property::with([
                'images',
                'inquiries',
                'visits',
            ])
                ->withTrashed()
                ->find($id);

            if (! $property) {
                throw new \App\Exceptions\AppException(
                    'Property not found to delete',
                    404
                );
            }

            // Prevent delete if there are pending inquiries
            $hasPendingInquiries = $property->inquiries()
                ->where('status', 'pending')
                ->exists();

            if ($hasPendingInquiries) {
                throw new \App\Exceptions\AppException(
                    'Cannot delete property with pending inquiries',
                    400
                );
            }

            // Prevent delete if there are pending or approved visits in future
            $hasActiveVisits = $property->visits()
                ->whereIn('status', ['pending', 'approved'])
                ->whereDate('visit_date', '>=', Carbon::today())
                ->exists();

            if ($hasActiveVisits) {
                throw new \App\Exceptions\AppException(
                    'Cannot delete property with active future visits',
                    400
                );
            }

            // Delete images from storage
            foreach ($property->images as $image) {

                if (Storage::disk('public')->exists($image->image)) {

                    Storage::disk('public')->delete($image->image);
                }
            }

            // Delete image records
            $property->images()->delete();

            // Force delete property
            $property->forceDelete();

            DB::commit();

            return $property;

        } catch (\Exception $e) {

            DB::rollBack();

            throw new \App\Exceptions\AppException(
                $e->getMessage(),
                $e->getCode() ?: 500
            );
        }

    }
}
