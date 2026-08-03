<?php

namespace App\Repositories;

use App\Interfaces\PasswordResetRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PasswordResetRepository implements PasswordResetRepositoryInterface
{

    /**
     * Recherche un utilisateur par son numéro.
     */
    public function findByPhone(string $phone): ?User
    {
        return User::where('phone', $phone)->first();
    }


    /**
     * Met à jour le mot de passe.
     */
    public function updatePassword(User $user, string $password): bool
    {
        return $user->update([
            'password' => Hash::make($password)
        ]);
    }
}
