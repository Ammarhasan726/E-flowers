<?php

namespace App\Http\Controllers;

use App\Models\product;
use App\Models\category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $category = $request->query('category');

        $query = product::query();
        if ($q) {
            $query->where('name', 'like', "%{$q}%");
        }
        if ($category) {
            $query->where('category_id', $category);
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = category::where('is_active', true)->get();

        return view('products.index', compact('products','categories','q','category'));
    }

    public function show($id)
    {
        $product = product::findOrFail($id);
        return view('products.show', compact('product'));
    }
}

