<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // index, create, store, show, edit, update, destroy
    public function index()
    {
        return view('products.index');
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        dd($request->all());
    }

    public function show()
    {
        return view('products.show');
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
        dd('Comment this to delete');
        $product->delete();
        // return rediredt to index
    }
}
