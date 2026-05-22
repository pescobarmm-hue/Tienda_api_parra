<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->randomElement([
            'Electrónica', 'Ropa', 'Hogar', 'Deportes',
            'Juguetes', 'Libros', 'Alimentos', 'Herramientas',
            'Belleza', 'Mascotas',
        ]);

        return [
            'name'        => $name,
            'description' => $this->faker->sentence(10),
            'slug'        => Str::slug($name),
            'is_active'   => true,
        ];
    }
}
