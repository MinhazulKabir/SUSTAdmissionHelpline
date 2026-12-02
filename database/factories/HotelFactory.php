<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Hotel>
 */
class HotelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Hotel '.fake()->unique()->company(),
            'address' => fake()->streetAddress().', Sylhet 3100',
            'phone' => '017'.fake()->numerify('########'),
            'description' => fake()->paragraph(),
        ];
    }
}
