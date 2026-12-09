
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_thresholds', function (Blueprint $table) {
            $table->id();

            $table->foreignId('store_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('article_id')
                ->constrained()
                ->restrictOnDelete();

            $table->unsignedInteger('threshold');

            $table->timestamps();

            $table->unique(['store_id', 'article_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_thresholds');
    }
};
