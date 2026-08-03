<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\Services\OtpService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Services\ReferralService;
use App\Http\Resources\AuthResource;


class AuthController extends Controller
{

    use ApiResponse;


    /**
     * Service d'authentification.
     */
    public function __construct(
        protected AuthService $authService,
        // Service de gestion des OTP
        protected OtpService $otpService
    ){}



    /**
     * Inscription d'un nouvel utilisateur.
     */
    public function register(RegisterRequest $request)
    {
        // Les données sont déjà validées
        $user = $this->authService
                     ->register($request->validated());

        return $this->successResponse(
            'Compte créé. Un code OTP a été envoyé.',
            new UserResource($user),
            201
        );
    }

    public function verifyPhone(VerifyOtpRequest $request)
    {
        $verified = $this->otpService->verifyPhone(
            $request->phone,
            $request->code
        );

        if (!$verified) {

            return response()->json([
                'success' => false,
                'message' => 'Code OTP invalide ou expiré.'
            ], 422);
        }
        return response()->json([
            'success' => true,
            'message' => 'Téléphone vérifié avec succès.'
        ]);
    }

    public function login(LoginRequest $request)
    {
        $result = $this->authService->login(
            $request->validated()
        );

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiants incorrects.'
            ], 401);
        }

        if ($result === 'not_verified') {

            return response()->json([
                'success' => false,
                'message' => 'Veuillez vérifier votre numéro.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie.',
            'data' => new AuthResource($result)
        ]);
    }

    /**
     * Déconnexion utilisateur
     */
    public function logout(Request $request)
    {
        // Supprime uniquement le token utilisé actuellement
        $request->user()
                ->currentAccessToken()
                ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie.'
        ]);
    }
}
