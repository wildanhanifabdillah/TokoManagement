<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();
        $query->applyFilters(
            $request,
            searchable: ['name','email','phone'],
            sortable: ['name','created_at']
        );
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        return $query->paginate($perPage);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:150|unique:suppliers,name',
            'email' => 'nullable|email|max:150|unique:suppliers,email',
            'phone' => ['nullable','string','max:20','regex:/^[0-9+\\-\\s()]+$/'],
            'address' => 'nullable|string|max:255',
            'notes'   => 'nullable|string|max:255',
        ]);

        return response()->json(Supplier::create($data), 201);
    }

    public function show(Supplier $supplier)
    {
        return $supplier;
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name'  => "sometimes|string|max:150|unique:suppliers,name,{$supplier->id}",
            'email' => "nullable|email|max:150|unique:suppliers,email,{$supplier->id}",
            'phone' => ['nullable','string','max:20','regex:/^[0-9+\\-\\s()]+$/'],
            'address' => 'nullable|string|max:255',
            'notes'   => 'nullable|string|max:255',
        ]);
        $supplier->update($data);
        return $supplier;
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return response()->json(['deleted' => true]);
    }
}
