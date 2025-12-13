<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();
        $query->applyFilters(
            $request,
            searchable: ['name','description'],
            sortable: ['name','created_at']
        );
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        return $query->paginate($perPage);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:255',
        ]);

        return response()->json(Category::create($data), 201);
    }

    public function show(Category $category)
    {
        return $category;
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'        => "sometimes|string|max:100|unique:categories,name,{$category->id}",
            'description' => 'nullable|string|max:255',
        ]);
        $category->update($data);
        return $category;
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(['deleted' => true]);
    }
}
