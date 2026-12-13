<?php

namespace App\Repositories;

use App\Models\User;
use App\Interfaces\AuthRepositoryInterface;
use App\Services\ReferralService;
use Illuminate\Support\Facades\Hash;
use App\Support\PhoneNumber;


class AuthRepository implements AuthRepositoryInterface
{

    protected ReferralService $referralService;


    public function __construct(
        ReferralService $referralService
    ) {
        $this->referralService = $referralService;
    }


    /**
     * Création d'un utilisateur dans la base.
     */
    public function createUser(array $data): User
    {

        // Recherche du parrain éventuel
        $sponsor = $this->referralService
            ->findSponsor(
                $data['sponsor_code'] ?? null
            );

        $data['phone'] = PhoneNumber::normalize($data['phone']);

        $user = User::create([

            // Nom complet
            'name' => $data['name'],

            // Téléphone
            'phone' => $data['phone'],

            // Mot de passe
            'password' => Hash::make(
                $data['password']
            ),

            // Code personnel
            'referral_code' =>
                $this->referralService
                    ->generateCode(),

            // Parrain
            'referred_by' =>
                $sponsor?->id,

        ]);


        // Création du portefeuille
        $user->wallet()->create([
            'balance' => 0
        ]);


        return $user;
    }


    /**
     * Recherche par téléphone.
     */
    public function findByPhone(
        string $phone
    ): ?User {

        return User::where(
            'phone',
            $phone
        )->first();
    }
}
