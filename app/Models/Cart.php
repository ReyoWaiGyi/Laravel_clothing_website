<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    //

    protected $fillable = ['user_id', 'session_id'];

    // A Cart has many individual items
    public function items()
    {
        return $this->hasMany(Cart_Item::class);
    }

    // A Cart belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
