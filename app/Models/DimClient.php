<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DimClient extends Model
{
    use HasFactory;
    protected $table = 'dim_client';
    protected $primaryKey = 'id_client';
    public $timestamps = false;
    protected $guarded = [];

    public function ventes()
    {
        return $this->hasMany(FaitVente::class, 'id_client');
    }

    public function livraisons()
    {
        return $this->hasMany(FaitLivraison::class, 'id_client');
    }

    public function commandes()
    {
        return $this->hasMany(DimCommande::class, 'id_client');
    }
}
