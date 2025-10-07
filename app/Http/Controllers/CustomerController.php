<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index() { return Customer::latest()->get(); }

    public function store(Request $r)
    {
        $data = $r->validate(['name'=>'required|string','phone'=>'nullable|string']);
        return response()->json(Customer::create($data), 201);
    }

    public function show(Customer $customer) { return $customer; }

    public function update(Request $r, Customer $customer)
    {
        $data = $r->validate(['name'=>'sometimes|string','phone'=>'nullable|string']);
        $customer->update($data);
        return $customer;
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return response()->json(['deleted'=>true]);
    }
}
