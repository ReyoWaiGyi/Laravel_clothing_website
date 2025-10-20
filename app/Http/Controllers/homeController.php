<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class homeController extends Controller
{
    //

    public function homePage()
    {
        $categories = Category::all();
        $products = Product::latest()->take(8)->get(); // Only get the latest 8 products
        return view(
            'Frontend.homePage',
            ['withNav' => true, 'withFooter' => true],
            compact('categories', 'products')
        );
    }
}

