<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ApiKey;

class CheckApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //on lit header x-api-key
        $key = $request->header('x-api-key');
        #si pas de clé = erreur 401
        abort_if(! $key, 401, 'Clé API manquante');
                
        //regarder si la clké existe bien dans la bdd
        $apiKey = ApiKey::where('key', hash('sha256', $key))->first();

        //clé inconnue =erreur 401
        abort_if(! $apiKey, 401, 'Clé API invalide');

        // reconnecte le user de la clé pour cette requête :
        // et  dans le controller, $request->user() renverra ce user
        $request->setUserResolver(fn () => $apiKey->user);

        //  on passe la requête vers le controller
        return $next($request);
    }
}
