<?php

namespace App\Services;

use App\Models\User;
use App\Models\OtpCode;
use Carbon\Carbon;

class OtpService
{
    // Service responsable de l'envoi des SMS
    protected SmsService $smsService;


    /**
     * Injection du service SMS
     */
    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }


    /**
     * Générer et envoyer un code OTP
     */
    public function sendOtp(User $user): bool
    {
        // Suppression des anciens codes OTP non utilisés
        OtpCode::where('user_id', $user->id)
            ->whereNull('verified_at')
            ->delete();

        // Génération d'un code à 6 chiffres
        $code = random_int(100000, 999999);


        // Enregistrement du code en base
        OtpCode::create([

            // Utilisateur concerné
            'user_id' => $user->id,

            // Téléphone destinataire
            'phone' => $user->phone,

            // Code envoyé
            'code' => $code,

            // Expiration dans 5 minutes
            'expires_at' => Carbon::now()->addMinutes(5),

        ]);

        // Message SMS
        $message = "Votre code de vérification est : {$code}. Il expire dans 5 minutes.";


        // Envoi via Twilio
        return $this->smsService->sendSms(
            $user->phone,
            $message
        );
    }

    public function sendOtpToPhone(string $phone): bool
    {
        OtpCode::where('phone', $phone)
            ->whereNull('verified_at')
            ->delete();

        $code = random_int(100000, 999999);

        OtpCode::create([
            'user_id' => null,
            'phone' => $phone,
            'code' => $code,
            'expires_at' => Carbon::now()->addMinutes(5),
        ]);
        $message = "Votre code de vérification est : {$code}. Il expire dans 5
         minutes.";

         return $this->smsService->sendSms($phone, $message);
    }

    /**
     * Vérifie un code OTP.
     *
     * Retourne l'objet OtpCode si le code est valide,
     * sinon retourne null.
     */
    public function verifyOtp(string $phone, string $code): ?OtpCode
    {
        // Recherche du dernier code non validé
        $otp = OtpCode::where('phone', $phone)
            ->where('code', $code)
            ->whereNull('verified_at')
            ->latest()
            ->first();

        // Aucun code trouvé
        if (!$otp) {
            return null;
        }

        // Vérification de l'expiration
        if ($otp->expires_at < now()) {
            return null;
        }

        // Marquer le code comme utilisé
        $otp->update([
            'verified_at' => now(),
        ]);

        return $otp;
    }

    /**
     * Vérifie définitivement le numéro de téléphone.
     */
    public function verifyPhone(string $phone, string $code): bool
    {
        // Vérification de l'OTP
        $otp = $this->verifyOtp($phone, $code);

        if (!$otp) {
            return false;
        }

        if($otp->user){
            $otp->user->update([
                'phone_verified_at' => now(),
            ]);
        }

        return true;
    }
}
