<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nim_nip' => 'required',
            'password' => 'required',
        ]);

        // 2. Cek Kredensial (Login pakai NIM/NIP)
        $credentials = $request->only('nim_nip', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'NIM atau Password salah.',
            ], 401);
        }

        // 3. Ambil Data User
        $user = User::where('nim_nip', $request->nim_nip)->firstOrFail();

        // 4. Buat Token Sanctum (Ini kuncinya!)
        // Token ini akan dipakai Android untuk request selanjutnya
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login Berhasil',
            'data' => [
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'Bearer',
            ]
        ]);
    }

    public function logout(Request $request)
    {
        // Hapus token yang sedang dipakai (Logout)
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil']);
    }
}