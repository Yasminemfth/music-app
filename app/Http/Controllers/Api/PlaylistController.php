<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index(Request $request)
    {
        //  middleware CheckApiKey a déjà vérifié la clé
        // et mis son user dans la requête
        $user = $request->user();

        // ses playlists avec leurs tracks
        $playlists = $user->playlists()->with('tracks')->get();

        // convertit données en JSON
        return $playlists;
    }
}