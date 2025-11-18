<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = category::paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255','image' => 'nullable|image']);
        $data = $request->only('name');
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories','public');
        }
        category::create($data);
        return redirect()->route('admin.categories.index')->with('success','Category created');
    }

    public function edit(category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, category $category)
    {
        $request->validate(['name' => 'required|string|max:255','image' => 'nullable|image']);
        $data = $request->only('name');
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories','public');
        }
        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success','Category updated');
    }

    public function destroy(category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success','Category deleted');
    }
}
