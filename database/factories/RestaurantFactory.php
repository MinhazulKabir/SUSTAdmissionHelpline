<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Restaurant>
 */
class RestaurantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company().' Restaurant',
            'address' => fake()->streetAddress().', Sylhet 3100',
            'phone' => '017'.fake()->numerify('########'),
            'description' => fake()->paragraph(),
        ];
    }
}
