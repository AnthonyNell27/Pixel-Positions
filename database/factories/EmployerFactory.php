<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employer>
 */
class EmployerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $imageId = fake()->unique()->numberBetween(1, 1000);
        return [
            'name' => fake()->company(),
            'logo' => "https://picsum.photos/id/{$imageId}/200/200",
            'user_id' => User::factory(),
        ];
    }
}
