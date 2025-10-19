<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MusiqueController extends Controller
{
    public function index()
    {
        $musiques = DB::table('musique')
            ->orderBy('date_ajout', 'desc')
            ->get();

        return view('welcome', compact('musiques'));
    }

    public function recherche(Request $request)
    {
        $vodoun = $request->query('vodoun');
        $artiste = $request->query('artiste');

        $query = DB::table('musique')->orderBy('date_ajout', 'desc');

        if ($vodoun) {
            $query->where('type_vodoun', 'like', "%$vodoun%");
        }

        if ($artiste) {
            $query->where('artiste', 'like', "%$artiste%");
        }

        $musiques = $query->get();

        return view('welcome', compact('musiques', 'vodoun', 'artiste'));
    }
}
