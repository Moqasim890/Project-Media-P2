<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Leverancier extends Model
{
    use HasFactory;
    protected $table = 'leverancier';
    protected $primaryKey = 'Id';
    public $timestamps = false; // Using custom timestamp fields
    
    protected $fillable = [
        'Naam',
        'ContactPersoon', 
        'LeverancierNummer',
        'Mobiel',
        'IsActief',
        'Opmerking'
    ];

    protected $casts = [
        'IsActief' => 'boolean',
        'DatumAangemaakt' => 'datetime',
        'DatumGewijzigd' => 'datetime'
    ];

    // Relationship with ProductPerLeverancier
    public function productLeveringen()
    {
        return $this->hasMany(ProductPerLeverancier::class, 'LeverancierId', 'Id');
    }
}
