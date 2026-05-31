<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'Nom' => fake()->lastName(),
            'Prenom' => fake()->firstName(),
            'Email' => fake()->unique()->safeEmail(),
            'Telephone' => fake()->numerify('2#######'),
            'DateDeNaissance' => fake()->date(),
            'Login' => fake()->unique()->userName(),
            'MotDePasse' => static::$password ??= Hash::make('password'),
            'Id_Role' => Role::query()->inRandomOrder()->value('Id_Role') ?? Role::factory(),
        ];
    }
}
