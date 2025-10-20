<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class shopController extends Controller
{
    //
    public function shopPage(Request $request)
    {
        // 1. Initialize the products query
        $productsQuery = Product::query();

        // 2. Filter products if a category slug is present
        if ($request->has('category')) {
            $categorySlug = $request->get('category');

            // Use whereHas to filter products by the category's slug
            $productsQuery->whereHas('category', function ($query) use ($categorySlug) {
                $query->where('slug', $categorySlug);
            });
        }

        // 3. Filter by search query
        if ($request->has('search') && !empty($request->get('search'))) {
            $searchQuery = $request->get('search');
            $productsQuery->where(function ($query) use ($searchQuery) {
                $query->where('name', 'like', '%' . $searchQuery . '%')
                      ->orWhere('description', 'like', '%' . $searchQuery . '%');
            });
        }

        // 4. Filter by price range
        if ($request->has('min_price') && !empty($request->get('min_price'))) {
            $minPrice = (float) $request->get('min_price');
            $productsQuery->where('price', '>=', $minPrice);
        }

        if ($request->has('max_price') && !empty($request->get('max_price'))) {
            $maxPrice = (float) $request->get('max_price');
            $productsQuery->where('price', '<=', $maxPrice);
        }

        // 5. Execute the query with pagination (applies any filter set above)
        $products = $productsQuery->paginate(12);

        // 6. Retrieve all categories (for the navigation)
        $categories = Category::all();

        // 7. Get min and max prices for the price filter
        $minPriceAvailable = Product::min('price');
        $maxPriceAvailable = Product::max('price');

        // 8. Define the layout configuration variables
        $withNav = true;
        $withFooter = true;

        // 9. Return the view, combining ALL variables into a single compact() array
        return view('Frontend.shop', compact('products', 'categories', 'withNav', 'withFooter', 'minPriceAvailable', 'maxPriceAvailable'));
    }

    public function productDetails(string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        return view('Frontend.productDetails', [
            'product' => $product,
        ]);
    }

    public function aboutUs()
    {
        $categories = Category::all();

        return view(
            'Frontend.aboutUs',
            ['withNav' => true, 'withFooter' => true],
            compact('categories')
        );
    }


    public function contactUs()
    {
        $categories = Category::all();

        return view(
            'Frontend.contactUs',
            ['withNav' => true, 'withFooter' => true],
            compact('categories')
        );
    }
}
