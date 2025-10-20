<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Cart_Item;
use App\Models\Product;
use Illuminate\Http\Request;

class cartController extends Controller
{
    //

    public function addToCart(Request $request)
    {
        // 1. Validate input
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity;

        // 2. Find or Create the Cart
        if (auth()->check()) {
            // Logged-in user cart
            $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);
        } else {
            // Guest cart using session ID
            $sessionId = $request->session()->getId();
            $cart = Cart::firstOrCreate(['session_id' => $sessionId]);
        }

        // 3. Check if the item already exists in the cart_items table
        $cartItem = Cart_Item::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            // Item exists: Update quantity
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            // Item is new: Create new cart_item record
            Cart_Item::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price_at_addition' => $product->price,
            ]);
        }

        return back()->with('success', $product->name . ' added to cart!');
    }

    public function showCart(Request $request)
    {
        $cart = null;
        $cartItems = collect([]); // Initialize as an empty Laravel Collection
        $subtotal = 0;

        // 1. Find the current user's or guest's cart record
        if (auth()->check()) {
            $cart = Cart::where('user_id', auth()->id())->first();
        } else {
            $sessionId = $request->session()->getId();
            $cart = Cart::where('session_id', $sessionId)->first();
        }

        // 2. Fetch items and calculate subtotal if a cart exists
        if ($cart) {
            // Eager-load the related 'product' for each item to get the name/image/price
            $cartItems = $cart->items()->with('product')->get();

            // Calculate the subtotal
            $subtotal = $cartItems->sum(function ($item) {
                return $item->price_at_addition * $item->quantity;
            });
        }

        // 3. Return the dedicated cart view with all necessary data
        // We are relying on the view `Frontend/cart.blade.php` which uses $cartItems and $subtotal
        return view('Frontend.cart', compact('cartItems', 'subtotal'));
    }

    public function removeFromCart(Request $request, $cartItemId)
    {
        // 1. Find the specific item in the cart_items table using the ID passed in the URL.
        $cartItem = Cart_Item::find($cartItemId);

        if (!$cartItem) {
            return back()->with('error', 'The item could not be found in your cart.');
        }

        $productName = $cartItem->product->name ?? 'Item';

        // 2. Delete the item record.
        $cartItem->delete();

        // 3. Redirect back to the cart page with a success message.
        return back()->with('success', $productName . ' was successfully removed from your cart.');
    }
}
