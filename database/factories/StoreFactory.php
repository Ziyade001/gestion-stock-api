<?php

namespace Database\Factories;

use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Store>
 */
class StoreFactory extends Factory
{
    protected $model = Store::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('MAG-####')),
            'name' => 'Magasin ' . fake()->city(),
            'address' => fake()->address(),
        ];
    }
}
