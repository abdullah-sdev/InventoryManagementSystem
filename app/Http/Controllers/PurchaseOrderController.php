<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    //
    public function index()
    {
        return view('purchaseorders.index');
    }

    public function create()
    {
        return view('purchaseorders.create');
    }

    public function store(Request $request)
    {
        dd($request->all());
    }
    public function show()
    {
        return view('purchaseorders.show');
    }

    public function edit(PurchaseOrder $purchaseorder)
    {
        return view('purchaseorders.edit');
    }

    public function update(Request $request, PurchaseOrder $purchaseorder)
    {
        dd($request->all());
    }

    public function destroy(PurchaseOrder $purchaseorder)
    {
        //
        dd('Comment this to delete');
        $purchaseorder->delete();
    }
}
