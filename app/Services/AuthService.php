<?php

namespace App\Services;

use App\Interfaces\AuthRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Services\ReferralService;


class AuthService
{

    public function __construct(
        protected AuthRepositoryInterface $authRepository,

        // Service responsable des OTP
        protected OtpService $otpService,
        protected ReferralService $referralService
    ) {}


    /**
     * Inscription d'un utilisateur.
     */
    public function register(array $data)
    {

        return DB::transaction(function () use ($data) {


            // Génération automatique du code de parrainage
            $data['referral_code'] = $this->referralService->generateCode();

            // Création de l'utilisateur
            $user = $this->authRepository
                         ->createUser($data);


            // Attribution du rôle utilisateur avec Spatie
            $user->assignRole('user');


            // Génération et envoi du code OTP
            $this->otpService->sendOtp($user);


            return $user;

        });

    }

    /**
     * Connexion utilisateur
     */
    public function login(array $data)
    {

        // Recherche par téléphone
        $user = User::where('phone', $data['phone'])
                    ->first();


        // Vérification utilisateur + mot de passe
        if (!$user || !Hash::check($data['password'], $user->password)) {

            return null;
        }


        // Vérifier que le téléphone est validé
        if (is_null($user->phone_verified_at)) {
            return 'not_verified';
        }


        // Supprimer les anciens tokens
        $user->tokens()->delete();

        // Création du nouveau token API Sanctum
        $token = $user
                ->createToken('auth_token', ['*'])
                ->plainTextToken;


        return [
            'user' => $user,
            'token' => $token
        ];
    }
}
