<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
            'user_id',
            'items',
            'status_order_id',
            'point_id',
            'total_price',
            'delet'
        ];

    protected $casts = [
        'items' => 'array',
    ];
}
