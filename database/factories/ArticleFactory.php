<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        return [
            'sku' => strtoupper(fake()->unique()->bothify('ART-#####')),
            'name' => fake()->randomElement([
                'Ordinateur portable',
                'Clavier sans fil',
                'Souris optique',
                'Écran LED',
                'Disque SSD',
                'Imprimante',
                'Routeur Wi-Fi',
                'Casque audio',
            ]),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(5000, 500000),
        ];
    }
}
