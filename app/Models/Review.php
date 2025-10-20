<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    //

    protected $fillable = [
        'product_id',
        'user_id',      // Critical for linking to the reviewer
        'rating',
        'body',         // The review text
    ];

    // app/Models/Review.php
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
