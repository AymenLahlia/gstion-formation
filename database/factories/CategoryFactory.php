<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name_fr' => fake()->unique()->sentence(3),
            'name_en' => fake()->unique()->sentence(3),
            'description' => fake()->paragraph(),
            'is_active' => true,
        ];
    }
}
