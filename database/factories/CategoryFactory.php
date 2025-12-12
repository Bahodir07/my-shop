<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // ucfirst делает первую букву заглавной
            // fake()->word() придумывает одно случайное слово (например, "Technology")
            'name' => ucfirst(fake()->unique()->word()),
        ];
    }
}
