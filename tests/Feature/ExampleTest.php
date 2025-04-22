<?php

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_with_correct_credentials()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123')
        ]);

        $response = $this->post('/login/submit', [
            'email' => 'test@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $response->assertRedirect(route('user')); // Pastikan ini mengarah ke halaman user
    }


    public function test_login_with_invalid_credentials()
    {
        $response = $this->post('/login/submit', [
            'email' => 'wrong@example.com',
            'password' => 'wrongpassword',
            'role' => 'user',
        ]);

        $response->assertSessionHas('gagal'); // Pastikan pesan gagal ada di session
    }

}
