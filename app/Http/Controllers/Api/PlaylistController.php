<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index(Request $request)
    {
        // lit la clé envoyée : dans le header le fameux "X-API-KEY" 
        $key = $request->header('X-API-KEY') ?? $request->query('api_key');

        // on look si la clé est en bdd
        $apiKey = ApiKey::where('key', $key)->first();

        // si Pas de clé ou clé inconnue = erreur 401 
        abort_if(! $apiKey, 401, 'Clé API invalide');

        // récupère le user à qui appartient la clé
        $user = $apiKey->user;

        // ses playlists avec leurs tracks 
        $playlists = $user->playlists()->with('tracks')->get();

        // renvoie directement convertit en JSON
        return $playlists;
    }
}