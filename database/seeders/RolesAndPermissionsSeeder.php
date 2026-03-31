<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Réinitialiser les rôles et permissions en cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Définir les permissions
        $permissions = [
            'gérer les utilisateurs',
            'gérer les catégories',
            'gérer les formations',
            'gérer les sessions',
            'gérer les inscriptions',
            'publier une formation',
            'voir le tableau de bord',
            'gérer le blog',
            'consulter les rapports',
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. Créer les rôles et assigner les permissions

        // Super Admin (toutes les permissions)
        $superAdmin = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->syncPermissions($permissions);

        // Admin (toutes les permissions sauf peut-être certaines actions ultra-sensibles, mais on donne tout ici)
        $admin = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions($permissions); // L'admin peut aussi tout gérer selon l'énoncé

        // Formateur (publier, gérer sessions/formations/inscriptions, tableau de bord, etc.)
        $formateur = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'formateur']);
        $formateur->syncPermissions([
            'voir le tableau de bord',
            'publier une formation',
            'gérer les formations',
            'gérer les sessions',
            'gérer les inscriptions',
            'consulter les rapports'
        ]);

        // Participant (voir tableau de bord par défaut)
        $participant = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'participant']);
        $participant->syncPermissions([
            'voir le tableau de bord'
        ]);
        
        // Créer un utilisateur Admin d'exemple
        $exampleAdmin = \App\Models\User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        if (!$exampleAdmin->hasRole('admin')) {
            $exampleAdmin->assignRole('admin');
        }
    }
}
