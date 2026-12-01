<?php

namespace Database\Factories;

use App\Models\Monastic;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Monastic>
 */
class MonasticFactory extends Factory
{
    protected $model = Monastic::class;

    public function definition(): array
    {
        $ordinationDate = $this->faker->dateTimeBetween('-30 years', '-5 years');
        $preceptDate = $this->faker->dateTimeBetween($ordinationDate, '-1 year');

        return [
            'code' => (string) Str::uuid7(),
            'version' => 1,
            'dharma_name' => 'Thích '.$this->faker->firstName(),
            'full_name' => $this->faker->name(),
            'han_nom_name' => null,
            'lineage_sect' => 'Lâm Tế Chánh Tông',
            'teacher_name' => 'Hòa thượng Bổn sư',
            'gender' => $this->faker->randomElement(['male', 'female']),
            'role_at_temple' => $this->faker->randomElement(['Trụ trì', 'Phó trụ trì', 'Tri sự', 'Chúng trưởng']),
            'rank_title' => $this->faker->randomElement(['Hòa thượng', 'Thượng tọa', 'Đại đức', 'Ni sư']),
            'avatar' => null,
            'display_order' => $this->faker->numberBetween(1, 50),
            'user_id' => null,
            'is_current' => true,
            'is_published' => true,
            'is_deceased' => false,
            'date_of_death' => null,
            'ordination_date' => $ordinationDate->format('Y-m-d'),
            'precept_date' => $preceptDate->format('Y-m-d'),
            'education_level' => 'Cử nhân Phật học',
            'biography' => $this->faker->paragraph(),
        ];
    }
}
