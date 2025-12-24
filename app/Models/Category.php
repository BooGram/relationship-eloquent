<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    //protected $fillable = ['name'];//

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
