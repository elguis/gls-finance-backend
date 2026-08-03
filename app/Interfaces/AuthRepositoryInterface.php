<?php

namespace App\Interfaces;

use App\Models\User;

interface AuthRepositoryInterface
{
    /**
     * Créer un nouvel utilisateur.
     */
    public function createUser(array $data): User;


    /**
     * Trouver un utilisateur par son numéro.
     */
    public function findByPhone(string $phone): ?User;
}
