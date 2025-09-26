<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TirozamiController extends Controller
{
    public function index()
    {
        return view('tirozami');
    }

    public function tirage(Request $request)
    {
        $noms = $request->input('noms');
        $nomChoisi = $noms ? $noms[array_rand($noms)] : "Aucun nom fourni !";

       
        DB::table('tirages')->insert([
            'titre' => $request->input('titre'),
            'noms' => json_encode($noms),
            'resultat' => $nomChoisi,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return view('tirozami', [
            'resultat' => $nomChoisi,
            'titre' => $request->input('titre')
        ]);
    }
}
