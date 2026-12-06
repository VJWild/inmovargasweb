<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'full_name',
        'email',
        'password',
        'phone',
        'role',
        'avatar',
        'social_networks',
        'medals',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'social_networks' => 'array', // Transforma el JSON a Array automáticamente
        'medals' => 'array',
    ];

    // Relación: Un asesor tiene muchas propiedades
    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }
}
