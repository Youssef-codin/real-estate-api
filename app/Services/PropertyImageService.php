<?php
namespace App\Services;

use App\Models\PropertyImage;
use Illuminate\Container\Attributes\Storage;

class PropertyImageService
{
    // uploud mult images
    public function upload(int $propertyId, array $images)
    {
        $uploaded = [];

        foreach ($images as $index => $image) {
            $path = $image->store('properties', 'public');

            $uploaded[] = PropertyImage::create([
                'property_id' => $propertyId,
                'image_url'   => $path,
                'is_primary'  => $index === 0,
            ]);
        }

        return $uploaded;
    }

    // Delete image
    public function delete(int $id)
    {
        $image = PropertyImage::find($id);

        if (! $image) {
            throw new \App\Exceptions\AppException('Image not found', 404);
        }

        Storage::disk('public')->delete($image->image_url);

        $image->delete();

        return true;
    }

    // Set primary image
    public function setPrimary(int $id)
    {
        $image = PropertyImage::find($id);

        if (! $image) {
            throw new \App\Exceptions\AppException('Image not found', 404);
        }

        // reset all
        PropertyImage::where('property_id', $image->property_id)
            ->update(['is_primary' => false]);

        // set selected
        $image->update(['is_primary' => true]);

        return $image;
    }

    // get images for specfic property
    public function getByProperty(int $propertyId)
    {
        return PropertyImage::where('property_id', $propertyId)->get();
    }
}
