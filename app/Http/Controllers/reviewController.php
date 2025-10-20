<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class reviewController extends Controller
{
    //
    public function reviewStore(Request $request, Product $product)
    {
        // Ensure the user is logged in before allowing a review
        if (!auth()->check()) {
            return back()->with('error', 'You must be logged in to leave a review.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'body' => 'nullable|string|max:1000',
        ]);

        // Create the review linked to the product and the currently authenticated user
        $product->reviews()->create([
            'user_id' => auth()->id(), // ✨ CRITICAL: Links to the logged-in user
            'rating' => $validated['rating'],
            'body' => $validated['body'],
        ]);

        // Redirect back to the product detail page
        return back()->with('success', 'Thank you for your review!');
    }
}
