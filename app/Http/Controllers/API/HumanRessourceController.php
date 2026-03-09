<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HumanRessourceController extends Controller
{
    public function nouveau_rapport()
    {
        $data = DB::table('RH_nouveau_rapport')->get();
        return response()->json($data);
    }
}
