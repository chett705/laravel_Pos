<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
// use Illuminate\Foundation\Auth\User;
class ProductController extends Controller
{
    public function index()
    {
        
       
        $products = Product::with('category')->latest()->get();
        $categories = Category::all();

        return view('admin.product', compact('products', 'categories'));
    }

    public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'qty' => 'required|integer',
            'status' => 'required|in:1,0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = $request->hasFile('image') ? $request->file('image')->store('images/products', 'public') : null;

        $product = Product::create(array_merge($validated, ['image' => $imagePath]));

        return redirect()->back()->with('success', 'Product added successfully!');
    } catch (\Exception $e) {
        dd($e->getMessage());
    }
}


    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'qty' => 'required|integer',
            'status' => 'required|in:1,0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = $product->image;

       
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images/products', 'public');
        }

        $product->update([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'qty' => $validated['qty'],
            'price' => $validated['price'],
            'status' => $validated['status'],
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Product updated successfully!');
    }

    public function delete($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->back();
    }
}
