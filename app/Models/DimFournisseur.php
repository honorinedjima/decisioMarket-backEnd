<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DimFournisseur extends Model
{
    use HasFactory;
    protected $table = 'dim_fournisseur';
    protected $primaryKey = 'id_fournisseur';
    public $timestamps = false;
    protected $guarded = [];

    public function produits()
    {
        return $this->hasMany(DimProduit::class, 'id_fournisseur');
    }
}
