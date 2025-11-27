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
        try {
            // 1. Validasi Input dengan batasan panjang string
            $request->validate([
                'nim_nip'  => 'required|string|max:50',
                'password' => 'required|string|max:255',
            ]);

            // 2. Cek Kredensial ke Database
            $credentials = [
                'nim_nip'  => $request->nim_nip,
                'password' => $request->password,
            ];

            if (!Auth::attempt($credentials)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Login Gagal. Periksa NIM atau Password Anda.',
                ], 401);
            }

            // 3. Ambil Data User dan cek status aktif
            $user = User::where('nim_nip', $request->nim_nip)->firstOrFail();

            // Contoh cek jika user tidak aktif (asumsi ada kolom is_active)
            if (isset($user->is_active) && !$user->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun Anda tidak aktif. Silakan hubungi admin.',
                ], 403);
            }

            // 4. Generate Token
            $tokenName = 'android_auth_token';
            $token = $user->createToken($tokenName)->plainTextToken;

            // 5. Kirim Response JSON
            return response()->json([
                'success' => true,
                'message' => 'Login Berhasil!',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'nim' => $user->nim_nip,
                        'role' => $user->role,
                        'is_admin_eligible' => $user->is_admin_eligible,
                    ],
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                ],
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Input tidak valid.',
                'errors' => $ex->errors(),
            ], 422);
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server.',
                'error' => $ex->getMessage(),
            ], 500);
        }
    }


    /**
     * API Logout
     * Menghapus token yang sedang aktif
     */
    public function logout(Request $request)
    {
        try {
            $token = $request->user()->currentAccessToken();
            if ($token) {
                $token->delete();
                return response()->json([
                    'success' => true,
                    'message' => 'Logout berhasil. Token dihapus.'
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Token tidak ditemukan atau sudah dihapus.',
                ], 400);
            }
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server.',
                'error' => $ex->getMessage(),
            ], 500);
        }
    }
}
