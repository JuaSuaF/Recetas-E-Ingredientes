<?php

namespace Database\Factories;

use App\Models\IngredientRecipe;
use App\Models\Recipe;
use App\Models\Ingredient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IngredientRecipe>
 */
class IngredientRecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'recipe_id' => Recipe::inRandomOrder()->first()->id ?? Recipe::factory(),
            'ingredient_id' => Ingredient::inRandomOrder()->first()->id ?? Ingredient::factory(),
            'quantity' => (string) $this->faker->numberBetween(1, 500),
            'unit' => $this->faker->randomElement(['g', 'ml', 'unidades']),
            'status' => 'active',
        ];
    }
}
