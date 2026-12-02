<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Association;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Association>
 */
class AssociationFactory extends Factory
{
    public function definition(): array
    {
        $district = fake()->unique()->city();

        return [
            'name' => $district.' Students Association, SUST',
            'district' => $district,
            'description' => 'Student helpline desk and accommodation guidance for admission candidates from '.$district.'.',
        ];
    }
}
