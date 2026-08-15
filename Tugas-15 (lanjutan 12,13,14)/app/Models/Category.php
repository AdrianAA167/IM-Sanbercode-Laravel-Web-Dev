<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /**
     * Kolom yang boleh diisi lewat mass assignment (create/update).
     */
    protected $fillable = [
        'name',
        'description',
    ];
}
