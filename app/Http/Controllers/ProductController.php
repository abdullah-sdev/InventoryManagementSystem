<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Database\Query\Builder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->value();

        $products = Product::with('category', 'supplier', 'stock')
            ->when($search, fn ($query) => $query->where(function (Builder $query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('SKU', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products', 'search'));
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
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'SKU' => ['required', 'string', 'max:255', 'unique:products,SKU'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'minimum_quantity' => ['nullable', 'integer', 'min:0'],
        ]);

        $minimumQuantity = $validatedData['minimum_quantity'] ?? 5;
        unset($validatedData['minimum_quantity']);

        $product = Product::create($validatedData);

        Stock::create([
            'product_id' => $product->id,
            'quantity' => 0,
            'minimum_quantity' => $minimumQuantity,
        ]);

        return to_route('admin.products.index')->with('success', 'Product created.');
    }

    public function show(Product $product)
    {
        $product->load('category', 'supplier', 'stock', 'stockMovements.user');

        return view('products.show')->with('product', $product);
    }

    public function edit(Product $product)
    {
        $categories = Category::get();
        $suppliers = Supplier::get();

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'SKU' => 'required|string|max:255|unique:products,SKU,'.$product->id,
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
        ]);

        $product->update($validatedData);

        return to_route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        if ($product->purchaseItems()->exists() || $product->salesItems()->exists()) {
            return back()->with('error', 'Cannot delete a product that is used in purchase or sales orders.');
        }

        DB::transaction(function () use ($product): void {
            $product->stockMovements()->delete();
            $product->stock()->delete();
            $product->delete();
        });

        return to_route('admin.products.index')->with('success', 'Product deleted.');
    }
}
