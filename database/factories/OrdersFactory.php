<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrdersFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity   = $this->faker->numberBetween(1, 15);
        $unit_price = $this->faker->randomFloat(2, 5.00, 2999.99);

        return [
            'client_id'  => Client::factory(),
            'product_id' => Product::factory(),
            'quantity'   => $quantity,
            'unit_price' => $unit_price,
            'total'      => round($quantity * $unit_price, 2),
            'status'     => $this->faker->randomElement([
                'pending', 'processing', 'completed', 'cancelled',
            ]),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
