<?php

namespace Database\Factories;

use App\Models\TempleNotificationTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TempleNotificationTemplate>
 */
class TempleNotificationTemplateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => (string) Str::uuid7(),
            'name' => fake()->sentence(3),
            'slug' => fake()->unique()->slug(),
            'description' => fake()->sentence(),
            'channel' => 'email',
            'subject' => fake()->sentence(),
            'email_content' => fake()->paragraph(),
            'variables' => [],
            'is_active' => true,
        ];
    }
}
