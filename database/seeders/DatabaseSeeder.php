<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Enrollment;
use App\Models\Formation;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        // Super Admin par défaut
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@gstformation.com'],
            [
                'name'              => 'Super Admin',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->assignRole('super_admin');

        // Admin exemple
        $admin = User::firstOrCreate(
            ['email' => 'admin2@gstformation.com'],
            [
                'name'              => 'Administrateur',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        // Formateur exemple
        $formateur = User::firstOrCreate(
            ['email' => 'formateur@gstformation.com'],
            [
                'name'              => 'Jean Formateur',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $formateur->assignRole('formateur');

        // Participant exemple
        $participant = User::firstOrCreate(
            ['email' => 'participant@gstformation.com'],
            [
                'name'              => 'Marie Participante',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $participant->assignRole('participant');

        $extraParticipants = User::factory()
            ->count(4)
            ->create()
            ->each(fn (User $user) => $user->assignRole('participant'));

        $categories = Category::factory()->count(4)->create();

        $formations = collect();

        for ($i = 0; $i < 8; $i++) {
            $formations->push(Formation::factory()->create([
                'category_id' => $categories[$i % $categories->count()]->id,
            ]));
        }

        $trainingSessions = collect();

        foreach ($formations->take(5) as $index => $formation) {
            $trainingSessions->push(TrainingSession::create([
                'formation_id' => $formation->id,
                'formateur_id' => $formateur->id,
                'title' => 'Session ' . ($index + 1) . ' - ' . $formation->title_fr,
                'starts_at' => now()->addDays($index + 1)->setTime(9 + $index, 0),
                'ends_at' => now()->addDays($index + 1)->setTime(11 + $index, 0),
                'location' => 'Salle ' . chr(65 + $index),
                'capacity' => 20 + ($index * 5),
                'status' => $index < 3 ? 'planned' : 'completed',
                'notes' => 'Session générée automatiquement.',
            ]));
        }

        $participantPool = collect([$participant])->merge($extraParticipants);

        foreach ($participantPool as $participantUser) {
            $pickedFormation = $formations->random();
            $pickedSession = $trainingSessions->firstWhere('formation_id', $pickedFormation->id)
                ?? $trainingSessions->random();

            Enrollment::create([
                'formation_id' => $pickedFormation->id,
                'participant_id' => $participantUser->id,
                'training_session_id' => $pickedSession?->id,
                'enrolled_at' => now()->subDays(rand(1, 30)),
                'status' => fake()->randomElement(['enrolled', 'in_progress', 'completed']),
                'progress_percent' => fake()->numberBetween(10, 100),
                'completed_at' => fake()->optional()->dateTimeBetween('-10 days', 'now'),
            ]);
        }
    }
}
