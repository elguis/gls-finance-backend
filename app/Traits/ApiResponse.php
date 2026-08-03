<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Retourne une réponse de succès.
     *
     * @param string $message Message à afficher.
     * @param mixed $data Données retournées.
     * @param int $statusCode Code HTTP.
     */
    protected function successResponse(
        string $message,
        mixed $data = null,
        int $statusCode = 200
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    /**
     * Retourne une réponse d'erreur.
     *
     * @param string $message Message d'erreur.
     * @param mixed $errors Détails des erreurs.
     * @param int $statusCode Code HTTP.
     */
    protected function errorResponse(
        string $message,
        mixed $errors = null,
        int $statusCode = 400
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $statusCode);
    }
}
