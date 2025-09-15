<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    //
    // •	Inventory reports, low stock alerts, purchase/sales logs, etc.
    public function index()
    {
        return view('reports.index');
    }

    public function show()
    {
        return view('reports.show');
    }

}
