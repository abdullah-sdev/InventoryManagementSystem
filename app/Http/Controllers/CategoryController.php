<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function index()
    {
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        // dd($request);
        $category = Category::create($request->all());

        return redirect()->route('admin.categories.index');
    }

    public function edit(Category $category)
    {

        return view('categories.edit')->with('category', $category);
    }

    public function update(Request $request, Category $category)
    {
        dd($request->all(), $category);
    }

    public function destroy(Category $category)
    {
        // dd('Comment this to delete');
        $category->delete();

        return redirect()->route('admin.categories.index');
    }
}
