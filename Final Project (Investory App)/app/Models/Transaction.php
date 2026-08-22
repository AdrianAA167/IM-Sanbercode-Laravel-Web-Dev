<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'type',
        'amount',
        'notes',
    ];

    /**
     * Satu Transaction terjadi pada satu Product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Satu Transaction dilakukan oleh satu User (staff/admin).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
