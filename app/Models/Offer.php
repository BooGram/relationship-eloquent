<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\Relations\HasOne;

class Offer extends Model
{
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
