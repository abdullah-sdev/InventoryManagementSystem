<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        return view('suppliers.index');
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        dd($request->all());
    }

    public function show()
    {
        return view('suppliers.show');
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit');
    }

    public function update(Request $request, Supplier $supplier) {
        dd($request->all(), $supplier);
    }

    public function destroy(Supplier $supplier) {
        dd('Comment this to delete');
        $supplier->delete();
    }
}
