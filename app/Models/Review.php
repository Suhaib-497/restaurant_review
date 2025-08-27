<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Review extends Model
{
    protected $fillable=[
        'id',
        'restaurant_id',
        'user_id',
        'text',
        'sentiment_score',

    ];


    
    public function restaurant():BelongsTo
    {
        return $this->belongsTo(Restaurant::class,'restaurant_id');
    }

    public function user():BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }

}
