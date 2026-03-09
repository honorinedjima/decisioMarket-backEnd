<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DimCommande extends Model
{
    use HasFactory;
    protected $table = 'dim_commande';
    protected $primaryKey = 'id_commande';
    public $timestamps = false;
    protected $guarded = [];

    public function client()
    {
        return $this->belongsTo(DimClient::class, 'id_client');
    }

    public function employe()
    {
        return $this->belongsTo(DimEmploye::class, 'id_employe');
    }

    public function transporteur()
    {
        return $this->belongsTo(DimTransporteur::class, 'id_transporteur');
    }

    public function livraisons()
    {
        return $this->hasMany(FaitLivraison::class, 'id_commande');
    }
}
