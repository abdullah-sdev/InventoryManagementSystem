<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // index, create, store, show, edit, update, destroy
    public function index()
    {
        $products = Product::get();

        return view('products.index')->with('products', $products);
    }

    public function create()
    {
        $categories = Category::get();
        $suppliers = Supplier::get();
        $data = compact('categories', 'suppliers');

        return view('products.create')->with($data);
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $validatedData = $request->validate([
            'name' => 'required',
            'SKU' => 'required',
            'price' => 'required',
            'category_id' => 'required',
            'supplier_id' => 'required',
        ]);

        // Saves the Product
        $product = Product::create($validatedData);

        // Stock entry initialized at zero
        Stock::create([
            'product_id' => $product->id,
            'quantity' => 0,
            'minimum_quantity' => 5,
        ]);

        return redirect()->route('admin.products.index');
    }

    public function show(Product $product)
    {
        return view('products.show')->with('product', $product);
    }

    public function edit(Product $product)
    {
        dd($product);

        return view('products.edit');
    }

    public function update(Request $request, Product $product)
    {
        dd($request->all(), $product);
    }

    public function destroy(Product $product)
    {
        // dd('Comment this to delete');
        $product->delete();

        // return rediredt to index
        return redirect()->route('admin.products.index');
    }
}
