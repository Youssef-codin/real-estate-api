<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'phone', 'role_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // user has many favorite property
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    // user can inquire many property
    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }
    // user can request many property visit for diffrent property
    public function propertyVisits()
    {
        return $this->hasMany(PropertyVisit::class);
    }
    // user must belong to one role be agent , saller ,buyeer 
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
