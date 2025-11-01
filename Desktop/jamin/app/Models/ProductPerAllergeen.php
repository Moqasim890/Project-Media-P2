<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPerAllergeen extends Model
{
    protected $table = 'product_per_allergeen';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    
    protected $fillable = [
        'ProductId',
        'AllergeenId',
        'IsActief',
        'Opmerking'
    ];

    protected $casts = [
        'IsActief' => 'boolean',
        'DatumAangemaakt' => 'datetime',
        'DatumGewijzigd' => 'datetime'
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class, 'ProductId', 'Id');
    }

    public function allergeen()
    {
        return $this->belongsTo(AllergeenModel::class, 'AllergeenId', 'Id');
    }
}
