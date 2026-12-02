<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Transportation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transportation>
 */
class TransportationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'source' => fake()->streetName().', Sylhet',
            'middle_point' => fake()->optional()->streetName(),
            'destination' => 'SUST Main Gate, Kumargaon, Sylhet',
            'cost' => (string) fake()->numberBetween(10, 60),
        ];
    }
}
