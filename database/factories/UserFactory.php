<?php

namespace Database\Factories;

use App\Models\Rol;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'rut' => $this->generateRUT(),
            'nombre' => fake()->firstName(),
            'apellido' => fake()->lastName(),
            'email' => fake()->unique()->userName() . '@ventasfix.cl',
            'email_verified_at' => now(),
            'roles_id' => Rol::inRandomOrder()->first()->id,
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function generateRUT(): string
    {
        // Para que se generen numeros únicos
        // $number = 3551208; // Para pruebas con un RUT específico
        $number = fake()->unique()->numberBetween(1000000, 25000000);
        $reversed_number = array_reverse(str_split($number));
        
        // Multiplier inicia en 2 y termina en 7
        $suma = 0;
        $multiplier = 2;

        foreach ($reversed_number as $value) {
            $suma = $suma + ($value * $multiplier);
            $multiplier = $multiplier === 7 ? 2 : $multiplier + 1;
        }
        
        $dv = 11 - ($suma % 11);
        
        if ($dv === 11) return strval($number) . "-" . '0';
        if ($dv === 10) return strval($number) . "-" . 'K';
        
        return strval($number) . "-" . strval($dv);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
