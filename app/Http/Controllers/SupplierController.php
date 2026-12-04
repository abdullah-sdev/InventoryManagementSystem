<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->value();

        $suppliers = Supplier::withCount('products')
            ->when($search, fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('contact_info', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('suppliers.index', compact('suppliers', 'search'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_info' => ['required', 'string', 'max:255'],
        ]);

        Supplier::create($validated);

        return to_route('admin.suppliers.index')->with('success', 'Supplier created.');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load('products', 'purchaseOrders');

        return view('suppliers.show')->with('supplier', $supplier);
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit')->with('supplier', $supplier);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_info' => ['required', 'string', 'max:255'],
        ]);

        $supplier->update($validated);

        return to_route('admin.suppliers.index')->with('success', 'Supplier updated.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->products()->exists() || $supplier->purchaseOrders()->exists()) {
            return back()->with('error', 'Cannot delete a supplier that is used by products or purchase orders.');
        }

        $supplier->delete();

        return to_route('admin.suppliers.index')->with('success', 'Supplier deleted.');
    }
}
