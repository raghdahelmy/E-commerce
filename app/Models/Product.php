<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'quantity',
        'stock_status',
        'images',
        'is_active',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    // 👇 نخليها تظهر تلقائي
    protected $appends = ['image_urls'];

    public function getImageUrlsAttribute()
    {
        if (! $this->images) {
            return [];
        }

        return collect($this->images)->map(function ($image) {
            return asset('storage/' . $image);
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
