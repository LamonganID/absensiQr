<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function login_requires_nim_nip_and_password()
    {
        $response = $this->postJson(route('api.login'), []);
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['nim_nip', 'password']);
    }

    /** @test */
    public function login_fails_with_invalid_credentials()
    {
        $user = User::factory()->create([
            'nim_nip' => '123456',
            'password' => bcrypt('correct-password'),
        ]);

        $response = $this->postJson(route('api.login'), [
            'nim_nip' => '123456',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Login Gagal. Periksa NIM atau Password Anda.',
                 ]);
    }

    /** @test */
    public function login_fails_if_user_is_inactive()
    {
        $user = User::factory()->create([
            'nim_nip' => '123456',
            'password' => bcrypt('correct-password'),
            'is_active' => false,
        ]);

        $response = $this->postJson(route('api.login'), [
            'nim_nip' => '123456',
            'password' => 'correct-password',
        ]);

        $response->assertStatus(403)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Akun Anda tidak aktif. Silakan hubungi admin.',
                 ]);
    }

    /** @test */
    public function login_success_returns_token_and_user_data()
    {
        $user = User::factory()->create([
            'nim_nip' => '123456',
            'password' => bcrypt('correct-password'),
            'is_active' => true,
            'name' => 'Test User',
            'role' => 'student',
            'is_admin_eligible' => true,
        ]);

        $response = $this->postJson(route('api.login'), [
            'nim_nip' => '123456',
            'password' => 'correct-password',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data' => [
                         'user' => [
                             'id',
                             'name',
                             'nim',
                             'role',
                             'is_admin_eligible',
                         ],
                         'access_token',
                         'token_type',
                     ]
                 ]);
    }

    /** @test */
    public function logout_requires_authentication()
    {
        $response = $this->postJson(route('api.logout'));
        $response->assertStatus(401);
    }

    /** @test */
    public function logout_success_deletes_token()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson(route('api.logout'));

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Logout berhasil. Token dihapus.',
                 ]);
    }
}
