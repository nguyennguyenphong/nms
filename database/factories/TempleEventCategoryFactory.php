<?php

namespace Database\Factories;

use App\Models\TempleEventCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TempleEventCategory>
 */
class TempleEventCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'code' => 'TEC-'.fake()->unique()->numerify('#####'),
            'slug' => Str::slug($name),
            'event_category_name' => ucfirst($name),
            'description' => fake()->sentence(),
            'is_active' => true,
            'display_order' => fake()->numberBetween(1, 100),
            'version' => 1,
        ];
    }
}
