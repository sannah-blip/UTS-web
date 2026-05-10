<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'nama' => $this->faker->name,
        'kelas' => 'Kelas ' . rand(1,6),
        'ekskul' => $this->faker->randomElement(['Pramuka','Kesenian','Olahraga']),
        'hari_latihan' => $this->faker->randomElement(['Senin','Rabu','Jumat']),
'status_keaktifan' => $this->faker->boolean ? 1 : 0,
        ];
    }
}
