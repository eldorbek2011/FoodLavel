<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $table = 'foods';
    
    protected $fillable = [
        'name_uz',
        'name_ru',
        'name_en',
        'description',
        'image',
        'sizes_prices',
        'category_id'
    ];

    protected $casts = [
        'sizes_prices' => 'array'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
