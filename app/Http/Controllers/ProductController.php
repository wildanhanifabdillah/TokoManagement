<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()  { return Product::orderBy('id','desc')->get(); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name'=>'required|string',
            'price'=>'required|integer|min:0',
            'stock'=>'required|integer|min:0',
        ]);
        return response()->json(Product::create($data), 201);
    }

    public function show(Product $product) { return $product; }

    public function update(Request $r, Product $product)
    {
        $data = $r->validate([
            'name'=>'sometimes|string',
            'price'=>'sometimes|integer|min:0',
            'stock'=>'sometimes|integer|min:0',
        ]);
        $product->update($data);
        return $product;
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['deleted'=>true]);
    }
}
