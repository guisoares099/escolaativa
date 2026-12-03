<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory de Activity — útil para testes e para povoar rapidamente a BD.
 * O ActivitySeeder usa dados explícitos (mais fácil de explicar), mas a
 * factory fica aqui para testes futuros com `Activity::factory()->count(20)->create()`.
 */
class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        return [
            'title'       => ucfirst($this->faker->unique()->sentence(3)),
            'description' => $this->faker->paragraph(),
            'date'        => $this->faker->dateTimeBetween('-2 months', '+3 months')->format('Y-m-d'),
            'status'      => $this->faker->randomElement(['pendente', 'concluida']),
            'priority'    => $this->faker->randomElement(['baixa', 'media', 'alta']),
            'location'    => $this->faker->city(),
            'responsible' => $this->faker->name(),
            'category_id' => Category::query()->inRandomOrder()->value('id'),
        ];
    }
}