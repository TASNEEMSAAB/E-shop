<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        $categories = Category::pluck('id')->toArray();
        $admins = Admin::pluck('admin_id')->toArray();

        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(3),
            'category_id' => $this->faker->randomElement($categories),
            'price' => $this->faker->randomFloat(2, 10, 5000),
            'stock_quantity' => $this->faker->numberBetween(0, 500),
            'sku' => 'PROD-' . strtoupper($this->faker->bothify('??##??##')),
            'value_name' => $this->faker->optional()->sentence(2),
            'is_active' => $this->faker->boolean(80), // 80% chance of being active
            'admin_id' => $this->faker->randomElement($admins),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function active()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_active' => true,
            ];
        });
    }

    public function inactive()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_active' => false,
            ];
        });
    }

    public function outOfStock()
    {
        return $this->state(function (array $attributes) {
            return [
                'stock_quantity' => 0,
            ];
        });
    }

    public function lowStock()
    {
        return $this->state(function (array $attributes) {
            return [
                'stock_quantity' => $this->faker->numberBetween(1, 10),
            ];
        });
    }

    public function highPrice()
    {
        return $this->state(function (array $attributes) {
            return [
                'price' => $this->faker->randomFloat(2, 1000, 10000),
            ];
        });
    }
}