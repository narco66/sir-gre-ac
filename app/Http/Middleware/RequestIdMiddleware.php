<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pour générer et propager un ID de requête unique
 * Permet la corrélation des logs
 */
class RequestIdMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Utiliser l'ID existant ou en générer un nouveau
        $requestId = $request->header('X-Request-ID') ?? Str::uuid()->toString();

        // Stocker dans la requête
        $request->headers->set('X-Request-ID', $requestId);

        // Ajouter au contexte de log
        Log::shareContext([
            'request_id' => $requestId,
            'user_id' => auth()->id(),
            'ip' => $request->ip(),
        ]);

        // Exécuter la requête
        $response = $next($request);

        // Ajouter l'ID à la réponse
        $response->headers->set('X-Request-ID', $requestId);

        return $response;
    }
}
