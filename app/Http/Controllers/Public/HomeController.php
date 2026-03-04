<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contrôleur de la page d'accueil publique.
 *
 * IMPORTANT : Aucune donnée interne ne doit être exposée ici.
 * Pas de statistiques réelles, pas d'accès aux modèles sensibles,
 * pas d'endpoints appelant des données internes.
 */
class HomeController extends Controller
{
    public function index(Request $request): View
    {
        return view('public.home');
    }
}
