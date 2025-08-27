<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Restaurant extends Model
{
    
    protected $fillable=[
        
        'name',
        'city',
        'address',

    ];


    public function reviews():HasMany
    {
        return $this->hasMany(Review::class,'restaurant_id');
    }

     public function stat(): HasOne
    {
        return $this->hasOne(RestaurantStat::class, 'restaurant_id');
    }
}
