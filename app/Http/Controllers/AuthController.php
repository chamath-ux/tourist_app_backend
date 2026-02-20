<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        $user = Auth::user();

        $payload = [
            'iss' => "laravel-jwt",
            'sub' => $user->id,
            'iat' => time(),
            'exp' => time() + (config('jwt.ttl') * 60)
        ];

        $token = JWT::encode($payload, config('jwt.secret'), 'HS256');

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer'
        ]);
    }

    public function register(RegisterRequest $request)
    {


        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'is_active' => 1,
        ]);

        return response()->json(['message' => 'User registered successfully'], 201);
    }
}
