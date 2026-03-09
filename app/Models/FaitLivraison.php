<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaitLivraison extends Model
{
    use HasFactory;
    protected $table = 'fait_livraison';
    protected $primaryKey = 'id_livraison';
    public $timestamps = false;
    protected $guarded = [];

    public function commande()
    {
        return $this->belongsTo(DimCommande::class, 'id_commande');
    }

    public function date()
    {
        return $this->belongsTo(DimDate::class, 'id_date');
    }

    public function transporteur()
    {
        return $this->belongsTo(DimTransporteur::class, 'id_transporteur');
    }

    public function client()
    {
        return $this->belongsTo(DimClient::class, 'id_client');
    }

    public function produit()
    {
        return $this->belongsTo(DimProduit::class, 'id_produit');
    }
}
