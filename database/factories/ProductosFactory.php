<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Productos>
 */
class ProductosFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $precioVenta = fake()->numberBetween(100, 10000) * 10;
        $iva = 1.19;
        $precioNeto = round($precioVenta / $iva);

        $stockActual = fake()->numberBetween(0, 100);
        $stockMinimo = fake()->numberBetween(0, $stockActual);

        return [
            'sku' => fake()->unique()->numerify('PROD-####'),
            'nombre' => fake()->words(3, true),
            'descripcion_corta' => fake()->text(100),
            'descripcion_larga' => fake()->text(),
            'precio_neto' => $precioNeto,
            'precio_venta' => $precioVenta,
            'stock_actual' => $stockActual,
            'stock_minimo' => $stockMinimo,
            'stock_bajo' => $stockActual,
            'stock_alto' => $stockActual,
        ];
    }
}
