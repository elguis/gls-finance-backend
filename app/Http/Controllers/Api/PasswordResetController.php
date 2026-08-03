<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PasswordResetService;
use Illuminate\Http\Request;

class PasswordResetController extends Controller
{

    public function __construct(
        protected PasswordResetService $passwordResetService
    ) {}


    /**
     * Envoyer un OTP de réinitialisation
     */
    public function forgotPassword(Request $request)
    {
        // Validation des données reçues
        $request->validate([
            'phone' => 'required|string',
        ]);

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
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'code' => 'required|string',
        ]);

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
    public function resetPassword(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|min:8|confirmed',
        ]);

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
