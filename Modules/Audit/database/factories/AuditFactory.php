<?php

namespace Modules\Audit\Database\Factories;

use Illuminate\Support\Str;
use Modules\Users\Models\User;
use Modules\Audit\Models\Audit;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuditFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Audit\Models\Audit::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $actions = ['created', 'updated', 'deleted'];
        $entities = ['Task', 'User'];

        return [
            'id'         => Str::uuid(),
            'user_id'    => User::inRandomOrder()->first()->id ?? User::factory(),
            'action'     => $this->faker->randomElement($actions),
            'entity'     => $this->faker->randomElement($entities),
            'entity_id'  => Str::uuid(),
            'changes'    => [
                'before' => [
                    'title' => 'Old title',
                    'status' => 'pending',
                ],
                'after' => [
                    'title' => 'New title',
                    'status' => 'done',
                ],
            ],
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
