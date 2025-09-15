<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SalesOrderController extends Controller
{
    //

    /*
    *   •	Handle sales.
    *   •	Decrease stock when sale is fulfilled
    */


    public function index()
    {
        return view('salesorders.index');
    }

    public function create()
    {
        return view('salesorders.create');
    }

    public function store(Request $request)
    {
        dd($request->all());
    }

    public function show()
    {
        return view('salesorders.show');
    }

    public function edit()
    {
        return view('salesorders.edit');
    }

    public function update(Request $request)
    {
        dd($request->all());
    }

    public function destroy()
    {
        dd(request()->all());
    }
}
