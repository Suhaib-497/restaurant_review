<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantStat extends Model
{
    protected $fillable = [
        'restaurant_id',
        'review_count',
        'sentiment_sum',
        'sentiment_avg'
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id');
    }
}
