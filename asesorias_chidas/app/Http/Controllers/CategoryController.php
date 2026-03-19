<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories')); //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'numeric',
            'order' => 'integer',
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index')->
        with('success', 'Categoría creada');
    }

    /**
     * Display the specified resource.
     */
    public function show($cat_id)
    {
        $category = Category::findOrFail($cat_id);
        return view('categories.edit', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $cat_id)
    {
        $category = Category::findOrFail($cat_id);
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $cat_id)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'numeric',
            'order' => 'integer' ]);
        $category = Category::findOrFail($cat_id);
        $category->update($request->all());
        return redirect()->route('categories.index')->
                          with('success', 'Categoría actualizada');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($cat_id)
    {
        $category = Category::findOrFail($cat_id);
        $category->delete();

        return redirect()->route('categories.index')->
        with('success', 'Categoría eliminada');
    }
}




