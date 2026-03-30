<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
   
    public function index()
    {
        $cart = session()->get('cart', []);
        $products = Product::latest()->get();
        $categories = Category::all();

        return view('User.index', compact('products', 'categories', 'cart'));
    }

    
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('User.Order.cart', compact('cart'));
    }

    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "price" => $product->price,
                "qty" => 1,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back();
    }

    
    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back();
    }

    
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Your cart is empty!');
        }

        $total = array_sum(array_map(fn($item) => $item['price'] * $item['qty'], $cart));

        session()->forget('cart');

        return redirect()->back()->with('success', 'Checkout completed successfully!');
    }
}