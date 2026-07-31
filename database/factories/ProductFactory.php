<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->word().' Phone',
            'brand' => $this->faker->company,
            'price' => $this->faker->randomFloat(2, 300, 1500),
            'stock' => $this->faker->numberBetween(1, 20),
            'description' => $this->faker->sentence(),
            'image_url' => 'https://picsum.photos/seed/'.$this->faker->uuid.'/600/400',
        ];
    }
}
