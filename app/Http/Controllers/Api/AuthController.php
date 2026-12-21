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
        try {
            $this->authService->requestRegistration($request->validated());
            return $this->successResponse(
                'Code OTP envoyé. Vérifie ton numéro pour créer ton compte. ',
                null,
                200
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function verifyPhone(VerifyOtpRequest $request)
    {
        try {
            $user = $this->authService->verifyRegistration(
                $request->phone,
                $request->code
            );

            return $this->successResponse(
                'Téléphone vérifié, compte crée avec succès.',
                new UserResource($user),
                201
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

        public function resendOtp(Request $request)
    {
        try {
            $request->validate([
                'phone' => 'required|string',
            ]);

            $this->authService->resendRegistrationOtp($request->phone);

            return $this->successResponse(
                'Nouveau code OTP envoyé. Vérifie ton téléphone.',
                null,
                200
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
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
