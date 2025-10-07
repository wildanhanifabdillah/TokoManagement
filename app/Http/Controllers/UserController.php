<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return User::latest()->get(['id','name','email','created_at']);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);
        $data['password'] = Hash::make($data['password']);
        $u = User::create($data);
        return response()->json($u->only('id','name','email','created_at'), 201);
    }

    public function show(User $user)
    {
        return $user->only('id','name','email','created_at');
    }

    public function update(Request $r, User $user)
    {
        $data = $r->validate([
            'name' => 'sometimes|string',
            'email' => "sometimes|email|unique:users,email,{$user->id}",
            'password' => 'sometimes|min:6'
        ]);
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $user->update($data);
        return $user->only('id','name','email','created_at');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['deleted' => true]);
    }
}
