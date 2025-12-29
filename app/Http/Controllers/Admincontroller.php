<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class AdminController extends Controller
{
    // CATEGORY FORM
    public function addCategory()
    {
        return view('newadmin.addcategory');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Category::create($request->only('name', 'description'));

        return back()->with('success', 'Category added successfully');
    }

    // PRODUCT FORM
    public function addProduct()
    {
        $categories = Category::all();
        return view('newadmin.addproduct', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'name'        => 'required',
            'price'       => 'required|numeric',
            'quantity'    => 'required|integer'
        ]);

        Product::create($request->all());

        return back()->with('success', 'Product added successfully');
    }
}

