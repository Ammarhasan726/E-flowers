<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\product;
use App\Models\category;

class ProductController extends Controller
{
    public function index()
    {
        $products = product::with('category')->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image',
        ]);

        $data = $request->only(['name','price','description','stock','category_id']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products','public');
        }
        $data['slug'] =

            str()->slug($request->name) . '-' . substr(uniqid(), -6);

        product::create($data);
        return redirect()->route('admin.products.index')->with('success','Product created');
    }

    public function edit(product $product)
    {
        $categories = category::all();
        return view('admin.products.edit', compact('product','categories'));
    }

    public function update(Request $request, product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image',
        ]);
        $data = $request->only(['name','price','description','stock','category_id']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products','public');
        }
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success','Product updated');
    }

    public function destroy(product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success','Product deleted');
    }
}
