<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $fillable = [
            'product_id',
            'addons',
            'amount',
            'user_id',
            'delet'
        ];

    protected $casts = [
        'addons' => 'array',
    ];

}
