<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category','supplier']);
        $query->applyFilters(
            $request,
            searchable: ['name'],
            sortable: ['name','price','created_at'],
            filters: ['category_id' => 'category_id', 'supplier_id' => 'supplier_id']
        );
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        return $query->paginate($perPage);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name'        => 'required|string|max:150',
            'price'       => 'required|integer|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);
        $product = Product::create($data);
        return response()->json($product->load(['category','supplier']), 201);
    }

    public function show(Product $product)
    {
        return $product->load(['category','supplier']);
    }

    public function update(Request $r, Product $product)
    {
        $data = $r->validate([
            'name'        => 'sometimes|string|max:150',
            'price'       => 'sometimes|integer|min:0',
            'stock'       => 'sometimes|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);
        $product->update($data);
        return $product->load(['category','supplier']);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['deleted'=>true]);
    }
}
