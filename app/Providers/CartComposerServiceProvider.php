<?php

namespace App\Providers;

use App\Models\Cart;
use Illuminate\Support\ServiceProvider;
use View;

class CartComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //

        View::composer('layouts.navbar', function ($view) {

            $cartCount = 0;
            $cartItems = collect([]); // Initialize empty
            $subtotal = 0;

            // 1. Determine the correct cart (User or Guest)
            if (auth()->check()) {
                $cart = Cart::where('user_id', auth()->id())->first();
            } else {
                $sessionId = session()->getId();
                $cart = Cart::where('session_id', $sessionId)->first();
            }

            // 2. Fetch data if a cart record exists
            if ($cart) {
                // Fetch items and eagerly load the product relationship
                $cartItems = $cart->items()->with('product')->get();

                $cartCount = $cartItems->sum('quantity');

                $subtotal = $cartItems->sum(function ($item) {
                    return $item->price_at_addition * $item->quantity;
                });
            }

            // 3. Pass all variables to the navbar view
            $view->with([
                'cartCount' => $cartCount,
                'cartItems' => $cartItems,
                'subtotal' => $subtotal,
            ]);
        });
    }
}
