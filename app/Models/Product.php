<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

       protected $fillable = [
        'user_id',
        'brand',
        'model',
        'gender',
        'type',
        'original_price',
        'discount_price',
        'discount_end',
        'image',
    ];
        public function user()
    {
        return $this->belongsTo(User::class);
    }

}
