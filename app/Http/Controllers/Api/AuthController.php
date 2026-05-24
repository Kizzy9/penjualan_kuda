<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi inputan
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 2. Cek apakah email (username) dan password benar
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();

            // 3. Buat token acak (Kunci Rahasia)
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Login Berhasil!',
                'token' => $token,
                'tipe_token' => 'Bearer'
            ], 200);
        }

        // Jika salah, tolak aksesnya
        return response()->json(['message' => 'Username atau Password salah!'], 401);
    }
}