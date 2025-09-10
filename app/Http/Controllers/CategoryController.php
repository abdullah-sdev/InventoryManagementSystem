<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        dd($request);
    }

    public function edit(Category $category)
    {
        return view('categories.edit');
    }

    public function update(Request $request, Category $category)
    {
        dd($request->all(), $category);
    }

    public function destroy(Category $category )
    {
        dd('Comment this to delete');
        $category->delete();
    }
}
