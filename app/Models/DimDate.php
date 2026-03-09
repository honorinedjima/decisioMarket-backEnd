<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DimDate extends Model
{
    use HasFactory;
    protected $table = 'dim_date';
    protected $primaryKey = 'id_date';
    public $timestamps = false;
    protected $guarded = [];

    public function ventes()
    {
        return $this->hasMany(FaitVente::class, 'id_date');
    }

    public function livraisons()
    {
        return $this->hasMany(FaitLivraison::class, 'id_date');
    }
}
