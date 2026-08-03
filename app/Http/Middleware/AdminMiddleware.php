<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{

    /**
     * Vérifie que l'utilisateur est administrateur.
     */
    public function handle(Request $request, Closure $next): Response
    {

        // Vérifie si l'utilisateur est connecté
        if (!$request->user()) {

            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non authentifié.'
            ], 401);
        }

        // Vérifie le rôle admin avec Spatie
        if (!$request->user()->hasRole('admin')) {

            return response()->json([
                'success' => false,
                'message' => 'Accès réservé aux administrateurs.'
            ], 403);
        }

        return $next($request);
    }
}
