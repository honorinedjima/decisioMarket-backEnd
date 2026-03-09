<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LivraisonController extends Controller
{
    // L1 : Plus grands écarts de livraison
    public function l1_ecarts_livraison()
    {
        $data = DB::table('l1_ecarts_livraison')->get();
        return response()->json($data);
    }



    // L2 : Produits à réapprovisionner
    public function l2_produits_reappro()
    {
        $data = DB::table('l2_produits_reappro')->get();
        return response()->json($data);
    }


    // L3 : Quantités livrées par région et ville
    public function l3_quantites_region_ville()
    {
        $data = DB::table('l3_quantites_region_ville')->get();
        return response()->json($data);
    }

    // L4 : Commandes avec fournisseur même région
    public function l4_commandes_fournisseur_region()
    {
        $data = DB::table('l4_commandes_fournisseur_region')->get();
        return response()->json($data);
    }

    // L5 : Délai moyen par transporteur
    public function l5_delai_moyen_transporteur()
    {
        $data = DB::table('l5_delai_moyen_transporteur')->get();
        return response()->json($data);
    }




    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
