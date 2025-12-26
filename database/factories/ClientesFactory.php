<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Clientes>
 */
class ClientesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'rut' => $this->generateRUT(),
            'rubro' => fake()->word(),
            'razon_social' => fake()->company(),
            'telefono' => fake()->numerify('9########'),
            'direccion' => fake()->streetName() . " " . fake()->buildingNumber(),
            'nombre_contacto' => fake()->name(),
            'email_contacto' => fake()->unique()->safeEmail(),
        ];
    }

    public function generateRUT(): string
    {
        // Para que se generen numeros únicos
        $number = fake()->unique()->numberBetween(60000000, 99999999);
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
}