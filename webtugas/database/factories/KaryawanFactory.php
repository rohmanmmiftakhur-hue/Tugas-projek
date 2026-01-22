<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Karyawan>
 */
class KaryawanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'nik' => fake()->unique()->numerify('################'),
            'nama' => fake()->name(),
            'jk' => fake()->randomElement(['laki-laki', 'perempuan']),
            'asal' => fake()->city(),
            'tgl_lahir' => fake()->date(),
            'alamat' => fake()->address(),
        ];
    }
}
