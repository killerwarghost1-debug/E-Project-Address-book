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
   public function productForm()
    {
        $categories = Category::all();
        return view('newadmin.addproduct', compact('categories'));
    }

    public function storeProduct(Request $request)
{
    $request->validate([
        'category_id' => 'required',
        'name' => 'required',
        'price' => 'required|numeric',
        'quantity' => 'required|integer',
        'discount_rate' => 'nullable|numeric',
        'sale_start_date' => 'nullable|date',
        'sale_end_date' => 'nullable|date',
        'image' => 'required|image'
    ]);

    $imageName = time().'.'.$request->image->extension();
    $request->image->move(public_path('products'), $imageName);

    Product::create([
        'category_id' => $request->category_id,
        'name' => $request->name,
        'price' => $request->price,
        'quantity' => $request->quantity,
        'discount_rate' => $request->discount_rate ?? 0,
        'sale_start_date' => $request->sale_start_date,
        'sale_end_date' => $request->sale_end_date,
        'image' => $imageName,
        'description' => $request->description
    ]);

    return back()->with('success', 'Product Added Successfully');
}

 public function showProducts()
    {
        $products = Product::with('category')->get();
        return view('newadmin.products', compact('products'));
    }


     public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($product->quantity <= 0) {
            return back()->with('error', 'Product out of stock');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += 1;
        } else {
            $cart[$id] = [
                "name"  => $product->name,
                "price" => $product->final_price,
                "qty"   => 1,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Product added to cart');
    }



}

