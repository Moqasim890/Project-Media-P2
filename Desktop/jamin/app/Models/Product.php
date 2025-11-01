<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $table = 'product';
    protected $primaryKey = 'Id';
    public $timestamps = false; // Using custom timestamp fields
    
    protected $fillable = [
        'Naam',
        'Barcode',
        'IsActief',
        'Opmerking'
    ];

    protected $casts = [
        'IsActief' => 'boolean',
        'DatumAangemaakt' => 'datetime',
        'DatumGewijzigd' => 'datetime'
    ];

    // Relationship with ProductPerLeverancier  
    public function leveringen()
    {
        return $this->hasMany(ProductPerLeverancier::class, 'ProductId', 'Id');
    }

    // Relationship with ProductPerAllergeen
    public function allergenen()
    {
        return $this->hasMany(ProductPerAllergeen::class, 'ProductId', 'Id');
    }

    // Get latest delivery date
    public function getLaatsteLeveringAttribute()
    {
        return $this->leveringen()->max('DatumLevering');
    }

    // Get next expected delivery
    public function getVolgendeLeveringAttribute()
    {
        return $this->leveringen()
            ->whereNotNull('DatumEerstVolgendeLevering')
            ->min('DatumEerstVolgendeLevering');
    }

    // Check if product has stock (has deliveries)
    public function getHeeftVoorraadAttribute()
    {
        return $this->leveringen()->exists();
    }
}
