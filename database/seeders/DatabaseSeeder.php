<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Seller;
use App\Models\Stock;
use App\Models\StockThreshold;
use App\Models\Store;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Création de 3 magasins
        $stores = Store::factory()->count(3)->create();

        // Création de 8 articles communs aux 3 magasins
        $articles = Article::factory()->count(8)->create();

        // Quantités initiales prévues pour chaque magasin
        $quantities = [
            [50, 8, 0, 35, 12, 100, 5, 20],
            [15, 40, 25, 0, 60, 10, 30, 45],
            [5, 18, 70, 22, 0, 55, 14, 9],
        ];

        foreach ($stores as $storeIndex => $store) {

            // Chaque magasin possède deux vendeurs
            Seller::factory()
                ->count(2)
                ->for($store)
                ->create();

            foreach ($articles as $articleIndex => $article) {

                // Création du stock de cet article dans ce magasin
                Stock::factory()
                    ->for($store)
                    ->for($article)
                    ->create([
                        'quantity' => $quantities[$storeIndex][$articleIndex],
                    ]);

                // Définition du seuil d'alerte
                StockThreshold::factory()
                    ->for($store)
                    ->for($article)
                    ->create([
                        'threshold' => 10,
                    ]);
            }
        }
    }
}
