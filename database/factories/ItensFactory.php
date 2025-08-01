<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Departments;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ItensFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name" => $this->faker->name('male'),
            "description" =>  $this->faker->text(150),
            "quantity" => $this->faker->numberBetween(1, 24),
            "department_id" => Departments::create(["name" => $this->faker->name('male')])->id
        ];
    }
}
