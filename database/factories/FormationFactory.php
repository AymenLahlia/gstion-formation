<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Formation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Formation>
 */
class FormationFactory extends Factory
{
    protected $model = Formation::class;

    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'title_fr' => fake()->sentence(4),
            'title_en' => fake()->sentence(4),
            'short_description_fr' => fake()->sentence(10),
            'short_description_en' => fake()->sentence(10),
            'description_fr' => fake()->paragraphs(3, true),
            'description_en' => fake()->paragraphs(3, true),
            'price' => fake()->randomFloat(2, 100, 5000),
            'duration' => fake()->numberBetween(1, 40) . ' heures',
            'level' => fake()->randomElement(['Débutant', 'Intermédiaire', 'Avancé']),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'published_at' => fake()->optional()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
