<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'profile';

    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'nationality',
        'languages',
        'age',
        'bio',
        'user_id',
    ];

    protected $casts = [
        'languages' => 'array',
    ];

    /**
     * Satu Profile dimiliki oleh satu User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
