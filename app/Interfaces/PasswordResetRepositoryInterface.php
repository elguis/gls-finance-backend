<?php

namespace App\Interfaces;

use App\Models\User;

interface PasswordResetRepositoryInterface
{

    /**
     * Recherche un utilisateur par son numéro.
     */
    public function findByPhone(string $phone): ?User;


    /**
     * Met à jour le mot de passe.
     */
    public function updatePassword(User $user, string $password): bool;

}
