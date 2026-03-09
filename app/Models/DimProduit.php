<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DimProduit extends Model
{
    use HasFactory;
    protected $table = 'dim_produit';
    protected $primaryKey = 'id_produit';
    public $timestamps = false;
    protected $guarded = [];

    public function fournisseur()
    {
        return $this->belongsTo(DimFournisseur::class, 'id_fournisseur');
    }

    public function ventes()
    {
        return $this->hasMany(FaitVente::class, 'id_produit');
    }

    public function livraisons()
    {
        return $this->hasMany(FaitLivraison::class, 'id_produit');
    }
}
