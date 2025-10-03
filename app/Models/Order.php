<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'product_id', 'price', 'is_completed'];

  
        public function user(): BelongsTo
        {
            return $this->belongsTo(User::class, 'user_id');
        }

        public function product(){
            return $this->belongsTo(Product::class, 'product_id');
        }
    
}
