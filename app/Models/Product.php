<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // app/Models/Product.php
 protected $fillable = [
        'category_id',
        'name',
        'price',
        'quantity',
        'discount_rate',
        'sale_start_date',
        'sale_end_date',
        'image',
        'description'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // FINAL PRICE LOGIC
    public function getFinalPriceAttribute()
    {
        $today = now()->toDateString();

        if (
            $this->discount_rate > 0 &&
            $this->sale_start_date <= $today &&
            $this->sale_end_date >= $today
        ) {
            return $this->price - ($this->price * $this->discount_rate / 100);
        }

        return $this->price;
    }


        public function isOnSale()
{
    $today = now()->toDateString();

    return $this->discount_rate > 0 &&
           $this->sale_start_date &&
           $this->sale_end_date &&
           $today >= $this->sale_start_date &&
           $today <= $this->sale_end_date;
}

}
