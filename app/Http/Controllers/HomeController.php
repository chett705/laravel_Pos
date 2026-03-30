<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Container\Attributes\Auth as AttributesAuth;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $categoryCount = Category::count();
        $products = Product::latest()->get();

        $productCount = Product::count();
        $userCount = User::count();
        $totalSales = 0;


        return view('admin.index', [
            'categoryCount' => $categoryCount,
            'productCount' => $productCount,
            'userCount' => $userCount,
            'totalSales' => number_format($totalSales, 2),
        ], compact('products'));
    }
    public function customer()
    {
        $users = User::whereIn('userType', ['user', 'admin'])->latest()->get();
        $products = Product::latest()->get();
        $categories = Category::all();

        return view('admin.customer', compact('products', 'categories', 'users'));
    }





}
