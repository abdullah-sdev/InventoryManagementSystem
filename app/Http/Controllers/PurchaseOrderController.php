<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\StockMovement;
use App\Models\Supplier;
use DB;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    //
    public function index()
    {
        // $purchaseorders = PurchaseOrder::all();
        $orders = PurchaseOrder::with('supplier')->latest()->paginate(10);

        return view('purchaseorders.index')->with('orders', $orders);
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();

        // return view('purchase_orders.create', compact('suppliers', 'products'));
        return view('purchaseorders.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'date' => 'required|date',
            'items' => 'required|array|min:1',
        ]);

        DB::transaction(function () use ($request): void {
            $po = PurchaseOrder::create([
                'supplier_id' => $request->supplier_id,
                'status' => 'pending',
                'date' => $request->date,
            ]);

            foreach ($request->items as $item) {
                $po->items()->create($item);
            }
        });

        return redirect()->route('admin.purchaseorders.index')->with('success', 'Purchase order created.');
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

    public function markAsReceived(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'received') {
            return back()->with('info', 'Already received.');
        }

        DB::transaction(function () use ($purchaseOrder): void {
            $purchaseOrder->update(['status' => 'received']);

            foreach ($purchaseOrder->items as $item) {
                $product = $item->product;
                $product->increment('stock', $item->quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'in',
                    'quantity' => $item->quantity,
                    'reason' => 'Purchase Order #'.$purchaseOrder->id,
                ]);
            }
        });

        return back()->with('success', 'Purchase order marked as received. Stock updated.');
    }
}
