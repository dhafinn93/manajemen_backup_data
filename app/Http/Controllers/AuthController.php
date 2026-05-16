<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
    public function register(Request $request)
    {
        // Validasi input dari Postman
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required' // admin atau user
        ]);

        // Simpan ke database
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json([
            'message' => 'User baru berhasil dibuat!',
            'user' => $user
        ], 201);
    }

    public function login(Request $request) {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Login Gagal'], 401);
        }
        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken; // Membuat Token

        return response()->json(['token' => $token, 'role' => $user->role]);
    }
}
