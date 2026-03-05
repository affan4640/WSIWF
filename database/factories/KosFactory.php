<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kos>
 */
class KosFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_kos' => 'Kos ' . $this->faker->lastName(),
            'alamat' => $this->faker->address(),
            'harga_per_bulan' => $this->faker->numberBetween(500000, 2000000),
            'pemilik' => $this->faker->name(),
        ];
    }
}
