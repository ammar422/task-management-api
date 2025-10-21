<?php

namespace Modules\Users\Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Users\Models\User::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name'              => $this->faker->name,
            'email'             => $this->faker->unique()->safeEmail,
            'email_verified_at' => now(),
            'password'          => Hash::make('123456789'),
            // 'role'              => $this->faker->randomElement(['admin', 'user']),
            'role' => 'user',
            'remember_token'    => Str::random(10),
        ];
    }


    public function admin()
    {
        return $this->state(fn() => ['role' => 'admin']);
    }
}
