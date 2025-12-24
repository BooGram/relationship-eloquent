<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\Relations\HasManyThrough;

class Review extends Model
{
    public function products()
    {
        return $this->hasOne(Product::class);
    }
    
}
