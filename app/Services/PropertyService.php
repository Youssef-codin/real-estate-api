<?php
namespace App\Services;

use App\Http\Requests\Property\StorePropertyRequest;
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

    public function storePropertyWithImages(StorePropertyRequest  $request)
    {
        try {

            DB::beginTransaction();

            $property = Property::create([

                'title'             => $request->title,
                'description'       => $request->description,
                'price'             => $request->price,

                'type'              => $request->type,
                'property_type'     => $request->property_type,

                'bedrooms_count'    => $request->bedrooms_count,
                'bathrooms_count'   => $request->bathrooms_count,
                'area_size'         => $request->area_size,
                'floor_number'      => $request->floor_number,

                'payment_type'      => $request->payment_type,
                'installment_years' => $request->installment_years,
                'down_payment'      => $request->down_payment,

                'owner_type'        => $request->owner_type,

                'furnishing_status' => $request->furnishing_status,

                'address'           => $request->address,
                'city'              => $request->city,
                'country'           => $request->country,

                'features'          => $request->features,

                'agent_id'          => auth()->id(),
            ]);

            if ($request->hasFile('images')) {

                foreach ($request->file('images') as $image) {

                    $path = $image->store('properties', 'public');

                    $property->images()->create([
                        'image' => $path,
                    ]);
                }
            }

            DB::commit();

            return $property->load(['images', 'agent']);

        } catch (\Exception $e) {

            DB::rollBack();

            throw new \App\Exceptions\AppException(
                'Failed to create property',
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
