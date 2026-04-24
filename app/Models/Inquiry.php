<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
     use HasFactory;

    protected $fillable = [
        'message',
        'status',
        'property_id',
        'user_id',
    ];

    // The user who sent the inquiry

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // The property related to the inquiry

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
