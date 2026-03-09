<?php

use App\Http\Controllers\API\FinanceController;
use App\Http\Controllers\API\LivraisonController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Finance
Route::get('finance/f1-produits-remises', [FinanceController::class, 'f1_produitsremises']);
Route::get('finance/f2-ca-produit-categorie', [FinanceController::class, 'f2_ca_produit_categorie']);
Route::get('finance/f3-ca-pays-frais-port', [FinanceController::class, 'f3_ca_pays_frais_port']);
Route::get('finance/f4-ca-transporteur', [FinanceController::class, 'f4_ca_transporteur']);
Route::get('finance/f5-commandes-employe-remise', [FinanceController::class, 'f5_commandes_employe_remise']);



// Livraison

Route::get('livraison/l1-ecarts-livraison', [LivraisonController::class, 'l1_ecarts_livraison']);

Route::get('livraison/l2-produits-reappro', [LivraisonController::class, 'l2_produits_reappro']);

Route::get('livraison/l3-quantites-region-ville', [LivraisonController::class, 'l3_quantites_region_ville']);

Route::get('livraison/l4-commandes-fournisseur-region', [LivraisonController::class, 'l4_commandes_fournisseur_region']);

Route::get('livraison/l5-delai-moyen-transporteur', [LivraisonController::class, 'l5_delai_moyen_transporteur']);
