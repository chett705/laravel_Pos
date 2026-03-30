<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories =Category::all();
        return view('admin.category', compact('categories'));
    }

    public function store(Request $request)
    {
        Category::Insert([
        'name' => $request->name,
        'status' => $request->status,   
        'created_at' => now()

       ]);
        return redirect()->back()->with('success', 'Category added successfully!');
       
    }
    public function update(Request $request, $id)
    {
        Category::findOrFail($id)->update([
            'name' => $request->name,
             'status' => $request->status,
            'updated_at' => now()
        ]);
         return redirect()->back()->with('success', 'Category updated successfully!');
    }
    public function delete($id)
    {
        Category::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Category deleted successfully!');
    }

   
}
