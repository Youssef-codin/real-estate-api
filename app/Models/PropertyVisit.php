<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyVisit extends Model
{

    use HasFactory;

    protected $fillable = [
        'visit_date',
        'start_time',
        'end_time',
        'status',
        'note',
        'property_id',
        'user_id',
        'agent_id',
    ];

    // The property being visited

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    //The user who requested the visit

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //The agent handling the visit 

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}
