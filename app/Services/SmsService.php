<?php

namespace App\Services;

use Twilio\Rest\Client;
use Exception;
use App\Support\PhoneNumber;

class SmsService
{
    /**
     * Envoie un SMS via Twilio
     *
     * @param string $phone  Numéro du destinataire
     * @param string $message Message à envoyer
     * @return bool
     */
    public function sendSms(string $phone, string $message): bool
    {
        try {

            // Création du client Twilio avec les identifiants du fichier .env
            $twilio = new Client(
                env('TWILIO_SID'),
                env('TWILIO_TOKEN')
            );

            $phone = PhoneNumber::normalize($phone);

            // Envoi du SMS
            $twilio->messages->create(
                $phone,
                [
                    // Numéro Twilio expéditeur
                    'from' => env('TWILIO_PHONE'),

                    // Contenu du message
                    'body' => $message,
                ]
            );


            return true;

        } catch (Exception $e) {

            // En production, on enregistrera l'erreur dans les logs
            logger()->error(
                'Erreur envoi SMS Twilio : ' . $e->getMessage()
            );

            return false;
        }
    }
}
