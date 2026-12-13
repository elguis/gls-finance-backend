<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Services\PasswordResetService;

class PasswordResetController extends Controller
{

    public function __construct(
        protected PasswordResetService $passwordResetService
    ) {}


    /**
     * Envoyer un OTP de réinitialisation
     */
    public function forgotPassword(ForgotPasswordRequest $request)
    {

        // Envoi du code OTP
        $sent = $this->passwordResetService
                     ->sendResetCode($request->phone);

        if (!$sent) {

            return response()->json([
                'message' => 'Utilisateur introuvable'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Code OTP envoyé'
        ]);
    }



    /**
     * Vérification de l'OTP
     */
    public function verifyOtp(VerifyOtpRequest $request)
    {
        $verified = $this->passwordResetService
                         ->verifyResetCode(
                             $request->phone,
                             $request->code
                         );

        if (!$verified) {

            return response()->json([
                'message' => 'Code invalide ou expiré'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Code vérifié'
        ]);
    }



    /**
     * Nouveau mot de passe
     */
    public function resetPassword(ResetPasswordRequest $request)
    {

        $updated = $this->passwordResetService
                        ->resetPassword(
                            $request->phone,
                            $request->password
                        );

        if (!$updated) {

            return response()->json([
                'message' => 'Impossible de modifier le mot de passe'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Mot de passe modifié avec succès'
        ]);
    }
}
