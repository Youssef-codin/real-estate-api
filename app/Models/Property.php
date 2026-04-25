<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'price',

        'type',
        'property_type',

        'bedrooms_count',
        'bathrooms_count',
        'area_size',
        'floor_number',

        'payment_type',
        'installment_years',
        'down_payment',

        'owner_type',
        'furnishing_status',

        'address',
        'city',
        'country',

        'features',
        'status',

        'agent_id',
    ];

    // Casting

    protected $casts = [
        'price'        => 'decimal:2',
        'area_size'    => 'decimal:2',
        'down_payment' => 'decimal:2',
        'features'     => 'array',
    ];


    // Property belongs to an Agent (User)

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    // Property has many images

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    // Property has many inquiries

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    // Property has many visits to see the properity

    public function visits()
    {
        return $this->hasMany(PropertyVisit::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_primary', true);
    }
    
    // Property belongs to many users (favorites)

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}
