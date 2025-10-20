<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class categoryController extends Controller
{
    //

    public function showCategory()
    {

        $categories = Category::all();
        return view('Backend.category', compact('categories'), ['withSidebar' => true]);
    }

    public function edit(Category $category)
    {
        return view('Backend.categoryEdit', compact('category'));
    }

    public function create()
    {
        return view('Backend.categoryAdd');
    }

    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug', // prevent duplicate slugs
            'description' => 'nullable|string|max:1000',
        ]);

        // Create the category
        Category::create($validated);

        // Redirect back with success message
        return redirect()->route('showCategory')->with('success', 'Category added successfully!');
    }

    public function update(Request $request, Category $category)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string|max:1000',
        ]);

        // Update the user
        $category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
        ]);

        // Redirect back to users list with success message
        return redirect()->route('showCategory')->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('showCategory')->with('success', 'Category deleted successfully!');
    }
}
