<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class FinanceController extends Controller
{
    // F1 : Produits avec les plus grosses remises
    public function f1_produitsremises()
    {
        $data = DB::table('f1_produits_remises')->get();
        return response()->json($data);
    }

    // F2 : CA par produit avec sous-totaux par catégorie
    public function f2_ca_produit_categorie()
    {
        $data = DB::table('f2_ca_produit_categorie')->get();
        return response()->json($data);
    }

    // F3 : CA par pays avec frais de port
    public function f3_ca_pays_frais_port()
    {
        $data = DB::table('f3_ca_pays_fraisport')->get();
        return response()->json($data);
    }

    // F4 : CA par transporteur
    public function f4_ca_transporteur()
    {
        $data = DB::table('f4_ca_transporteur')->get();
        return response()->json($data);
    }

    // F5 : Commandes par employé avec remise moyenne
    public function f5_commandes_employe_remise()
    {
        $data = DB::table('f5_commandes_employe_remise')->get();
        return response()->json($data);
    }

    // F6 : CA et quantités par fournisseur
    public function f6_ca_quantite_fournisseur()
    {
        $data = DB::table('f6_ca_quantite_fournisseur')->get();
        return response()->json($data);
    }

    // F7 : Frais de port par transporteur
    public function f7_frais_port_transporteur()
    {
        $data = DB::table('f7_fraisport_transporteur')->get();
        return response()->json($data);
    }

    // F8 : CA et marge brute par produit
    public function f8_ca_marge_produit()
    {
        $data = DB::table('f8_ca_marge_produit')->get();
        return response()->json($data);
    }


}
