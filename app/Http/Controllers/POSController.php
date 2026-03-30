<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        $categories = Category::all();

        
        $cart = session()->get('cart', []);

        return view('admin.pos.index ', compact('products', 'categories', 'cart'));
    }

    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        
        if(isset($cart[$id])){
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

        if(isset($cart[$id])){
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back();
    }
    public function checkout()
{
    $cart = session()->get('cart', []);

    if(empty($cart)){
        return redirect()->back()->with('error', 'Your cart is empty!');
    }

    // Calculate totals
    $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['qty'], $cart));
    // $tax = $subtotal * 0.00;
    $total = $subtotal ;

  
    session()->forget('cart');

    return redirect()->back()->with('success', 'Checkout completed successfully!');
}

}
