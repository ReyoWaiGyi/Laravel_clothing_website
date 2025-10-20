<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart_Item extends Model
{
    //

    protected $fillable = ['cart_id', 'product_id', 'quantity', 'price_at_addition'];

    // A CartItem belongs to one cart
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    // A CartItem represents one product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
