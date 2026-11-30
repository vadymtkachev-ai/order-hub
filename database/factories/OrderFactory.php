<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Shop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'shop_id' => Shop::inRandomOrder()->value('id'),
            'customer_name' => fake()->name(),
            'number' => (string)fake()->unique()->numberBetween(1000, 99999),
            'total' => fake()->randomFloat(2, 10, 5000),
            'status' => fake()->randomElement(OrderStatus::cases()),
            'ordered_at' => fake()->dateTimeBetween('-3 months'),
        ];
    }
}
