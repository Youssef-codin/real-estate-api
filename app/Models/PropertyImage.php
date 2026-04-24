<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_url',
        'is_primary',
        'property_id',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    // Each image belongs to one property

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_primary', true);
    }
}
