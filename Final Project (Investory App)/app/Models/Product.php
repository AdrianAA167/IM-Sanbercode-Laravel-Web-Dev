<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'image',
        'description',
        'price',
        'stock',
        'category_id',
    ];

    /**
     * Satu Product dimiliki oleh satu Category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Satu Product bisa punya banyak riwayat Transaction (in/out).
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
