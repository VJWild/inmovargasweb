<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'transaction_type',
        'property_type',
        'price',
        'price_note',
        'bedrooms',
        'bathrooms',
        'total_area',
        'status',
        'description',
        'other_features',
        'address',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'bathrooms' => 'decimal:1',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Relación: Una propiedad pertenece a un asesor
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relación: Una propiedad tiene muchas imágenes
    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    // Helper para obtener solo la imagen de portada
    public function mainImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_main', true);
    }
}
