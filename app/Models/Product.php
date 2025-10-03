<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Enums\ProductStatusEnum;

class Product extends Model
{
    protected $fillable = ['name', 'price', 'description', 'status', 'category_id'];

    protected $casts = [
        'status' => ProductStatusEnum::class,
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        // default konvensi: pivot `product_tag`, kolom `product_id` & `tag_id`
        return $this->belongsToMany(Tag::class, 'product_tag', 'product_id', 'tags_id')
                    ->withTimestamps();
    }
}
