<?php

namespace App\Services;

use App\Interfaces\AuthRepositoryInterface;
use App\Models\User;
use App\Services\ReferralService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class AuthService
{

    public function __construct(
        protected AuthRepositoryInterface $authRepository,
        // Service responsable des OTP
        protected OtpService $otpService,
    ) {}


    /**
     * Inscription d'un utilisateur.
     */
    public function requestRegistration(array $data)
    {
        $phone = $data['phone'];

        if(User::where('phone', $phone)->exists())
        {
            throw new \Exception('Ce numéro est déjà utilisé.');
        }

        Cache::put('register_pending_'.$phone, [
            'name' => $data['name'],
            'phone' => $phone,
            'password' => $data['password'],
            'sponsor_code' => $data['sponsor_code'] ?? null,
        ], now()->addMinutes(10));

        $this->otpService->sendOtpToPhone($phone);

            return true;
    }

        public function resendRegistrationOtp(string $phone)
    {
        $pending = Cache::get('register_pending_'.$phone);

        if (!$pending) {
            throw new \Exception('Aucune inscription en cours pour ce numéro. Recommence l\'inscription.');
        }

        $this->otpService->sendOtpToPhone($phone);

        return true;
    }

    public function verifyRegistration(string $phone, string $code)
    {
        $otp = $this->otpService->verifyOtp($phone, $code);
        if(! $otp)
        {
            throw new \Exception('Code otp invalide ou expiré.');
        }
        $pending = Cache::get('register_pending_'.$phone);
        if(! $pending) {
            throw new \Exception('Demande d\'inscription expirée, recommence');
        }
        $user = DB::transaction(function () use ($pending) {
            $user = $this->authRepository->createUser($pending);
            $user->assignRole('user');
            $user->update(['phone_verified_at' => now()]);

            return $user;
        });
        Cache::forget('register_pending_'.$phone);
        return $user;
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
