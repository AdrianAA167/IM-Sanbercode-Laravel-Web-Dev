<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Satu Category punya banyak Product.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
