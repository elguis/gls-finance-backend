<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Création des permissions et attribution aux rôles
     */
    public function run(): void
    {

        // Liste des permissions de la plateforme
        $permissions = [

            // Gestion utilisateurs
            'users.view',
            'users.manage',

            // Gestion des plans d'investissement
            'plans.view',
            'plans.create',
            'plans.update',
            'plans.delete',

            // Gestion des investissements
            'investments.view',
            'investments.manage',

            // Gestion des retraits
            'withdrawals.view',
            'withdrawals.approve',
            'withdrawals.reject',

        ];


        // Création des permissions
        foreach ($permissions as $permission) {

            Permission::create([
                'name' => $permission,
                'guard_name' => 'web'
            ]);

        }


        // Récupération des rôles
        $superAdmin = Role::where('name', 'super-admin')->first();
        $admin = Role::where('name', 'admin')->first();
        $user = Role::where('name', 'user')->first();


        // Le super-admin possède tout
        $superAdmin->givePermissionTo(Permission::all());


        // L'admin possède les permissions de gestion
        $admin->givePermissionTo([

            'users.view',
            'users.manage',

            'plans.view',
            'plans.create',
            'plans.update',
            'plans.delete',

            'investments.view',
            'investments.manage',

            'withdrawals.view',
            'withdrawals.approve',
            'withdrawals.reject',

        ]);


        // Le user n'a pas de permissions administratives
    }
}
