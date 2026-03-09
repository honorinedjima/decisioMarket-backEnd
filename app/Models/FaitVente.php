<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaitVente extends Model
{
    use HasFactory;
    protected $table = 'fait_vente';
    protected $primaryKey = 'id_vente';
    public $timestamps = false;
    protected $guarded = [];

    public function client()
    {
        return $this->belongsTo(DimClient::class, 'id_client');
    }

    public function produit()
    {
        return $this->belongsTo(DimProduit::class, 'id_produit');
    }

    public function date()
    {
        return $this->belongsTo(DimDate::class, 'id_date');
    }

    public function transporteur()
    {
        return $this->belongsTo(DimTransporteur::class, 'id_transporteur');
    }

    public function employe()
    {
        return $this->belongsTo(DimEmploye::class, 'id_employe');
    }
}
