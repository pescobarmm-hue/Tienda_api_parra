<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name  = $this->faker->words(3, true);
        $price = $this->faker->randomFloat(2, 5.00, 2999.99);

        return [
            'name'        => ucfirst($name),
            'description' => $this->faker->paragraph(2),
            'price'       => $price,
            'stock'       => $this->faker->numberBetween(0, 200),
            'sku'         => strtoupper(Str::slug($name, '')) . rand(100, 999),
            'is_active'   => true,
            'category_id' => Category::factory(),
        ];
    }
}
