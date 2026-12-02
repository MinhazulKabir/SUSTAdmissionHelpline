<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\EmergencyInfo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmergencyInfo>
 */
class EmergencyInfoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'category' => fake()->randomElement(['Helpline', 'Medical', 'Security', 'Admission Tip']),
            'phone' => '999',
            'description' => fake()->paragraph(),
        ];
    }
}
