<?php
namespace App\Services;

use App\Exceptions\AppException;
use App\Models\Favorite;
use App\Models\Property;

class FavoriteService
{
    // Add to favorites
    public function add(int $userId, int $propertyId)
    {

        $property = Property::find($propertyId);
        if (! $property) {
            throw new AppException('Property not found', 404);
        }

        $exists = Favorite::where('user_id', $userId)
            ->where('property_id', $propertyId)
            ->exists();

        if ($exists) {
            throw new AppException('Already in favorites', 400);
        }

        return Favorite::create([
            'user_id'     => $userId,
            'property_id' => $propertyId,
        ]);
    }

    public function toggle(int $userId,int $propertyId)
    {
        $favorite = Favorite::where('user_id', $userId)
            ->where('property_id', $propertyId)
            ->first();

        // remove if exists
        if ($favorite) {
            $favorite->delete();

            return [
                'status'  => 'removed',
                'message' => 'Removed from favorites',
            ];
        }

        // add if not exists
        Favorite::create([
            'user_id'     => $userId,
            'property_id' => $propertyId,
        ]);

        return [
            'status'  => 'added',
            'message' => 'Added to favorites',
        ];
    }

    // Remove from favorites
    public function remove(int $userId, int $propertyId)
    {
        $favorite = Favorite::where('user_id', $userId)
            ->where('property_id', $propertyId)
            ->first();

        if (! $favorite) {
            throw new AppException('Favorite not found', 404);
        }

        $favorite->delete();

        return true;
    }

    // Get user favorites
    public function getUserFavorites($userId)
    {
        return Favorite::with('property')
            ->where('user_id', $userId)
            ->get();
    }
}
