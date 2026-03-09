<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DimTransporteur extends Model
{
    use HasFactory;
    protected $table = 'dim_transporteur';
    protected $primaryKey = 'id_transporteur';
    public $timestamps = false;
    protected $guarded = [];

    public function ventes()
    {
        return $this->hasMany(FaitVente::class, 'id_transporteur');
    }

    public function livraisons()
    {
        return $this->hasMany(FaitLivraison::class, 'id_transporteur');
    }

    public function commandes()
    {
        return $this->hasMany(DimCommande::class, 'id_transporteur');
    }
}
