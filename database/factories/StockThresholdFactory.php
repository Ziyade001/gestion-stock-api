<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\StockThreshold;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockThreshold>
 */
class StockThresholdFactory extends Factory
{
    protected $model = StockThreshold::class;

    public function definition(): array
    {
        return [
            'store_id' => Store::factory(),
            'article_id' => Article::factory(),
            'threshold' => fake()->numberBetween(5, 30),
        ];
    }
}
