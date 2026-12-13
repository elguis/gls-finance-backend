<?php

namespace App\Services;

use App\Interfaces\PasswordResetRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PasswordResetService
{

    public function __construct(
        protected PasswordResetRepositoryInterface $passwordResetRepository,
        protected OtpService $otpService
    ) {}


    /**
     * Envoyer un OTP pour la réinitialisation
     */
    public function sendResetCode(string $phone): bool
    {
        // Recherche de l'utilisateur
        $user = $this->passwordResetRepository
                     ->findByPhone($phone);

        // Si l'utilisateur n'existe pas
        if (!$user) {
            return false;
        }

        // Réutilisation du service OTP existant
        // On ne retourne pas le résultat du SMS, comme pour l'inscription :
        // si l'utilisateur existe, l'OTP est déjà créé en base, même si Twilio échoue en local
        $this->otpService->sendOtp($user);
        return true;
    }


    /**
     * Vérifier le code OTP
     */
    public function verifyResetCode(
        string $phone,
        string $code
    ): bool
    {
        // Vérification de l'OTP
        $otp = $this->otpService
                    ->verifyOtp($phone, $code);

        return $otp !== null;
    }



    /**
     * Modifier le mot de passe
     */
    public function resetPassword(
        string $phone,
        string $password
    ): bool
    {
        // Recherche de l'utilisateur
        $user = $this->passwordResetRepository
                     ->findByPhone($phone);

        if (!$user) {
            return false;
        }

        // Mise à jour du mot de passe
        return $this->passwordResetRepository
                    ->updatePassword(
                        $user,
                        $password
                    );
    }
}
