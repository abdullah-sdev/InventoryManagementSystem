<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::get();

        return view('suppliers.index')->with('suppliers', $suppliers);
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        Supplier::create($request->all());

        return redirect()->route('admin.suppliers.index');
    }

    public function show()
    {
        return view('suppliers.show');
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit');
    }

    public function update(Request $request, Supplier $supplier)
    {
        dd($request->all(), $supplier);
    }

    public function destroy(Supplier $supplier)
    {
        // dd('Comment this to delete');
        $supplier->delete();

        return redirect()->route('admin.suppliers.index');
    }
}
