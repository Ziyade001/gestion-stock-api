<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockThreshold extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'store_id',
        'article_id',
        'threshold',
    ];

    protected function casts(): array
    {
        return [
            'threshold' => 'integer',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
