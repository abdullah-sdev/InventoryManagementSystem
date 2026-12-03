<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::all();
        return view('stocks.index')->with('stocks', $stocks);
    }

    public function create()
    {
        return view('stocks.create');
    }

    public function store(Request $request)
    {
        //
        dd($request->all());
    }

    public function show()
    {
        return view('stocks.show');
    }

    public function edit(Stock $stock)
    {
        return view('stocks.edit');
    }

    public function update(Request $request, Stock $stock)
    {
        //
        dd(request()->all());
    }

    public function destroy(Stock $stock)
    {
        //
        dd(request()->all());
        $stock->delete();

    }

}
