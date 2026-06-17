<?php

namespace Tests\Feature\Api\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use LazilyRefreshDatabase;

    // ── POST /api/v1/login ─────────────────────────────────────────────────

    public function test_login_with_correct_credentials_and_active_account_returns_token(): void
    {
        $user = $this->makeActiveEmployee();

        $response = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure(['data' => ['token', 'expires_at']]);
    }

    public function test_login_with_inactive_account_returns_403(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password')]);
        $user->role = 'employee';
        $user->is_active = false;
        $user->save();

        $response = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('status', 'error');
    }

    public function test_login_with_wrong_password_returns_422(): void
    {
        $user = $this->makeActiveEmployee();

        $response = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_login_with_nonexistent_email_returns_422(): void
    {
        $response = $this->postJson('/api/v1/login', [
            'email' => 'nobody@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    // ── POST /api/v1/logout ────────────────────────────────────────────────

    public function test_logout_with_valid_token_returns_200_and_deletes_token(): void
    {
        $user = $this->makeActiveEmployee();
        $token = $user->createToken('api-token')->plainTextToken;

        $response = $this->withToken($token)
            ->postJson('/api/v1/logout');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_logout_without_token_returns_401(): void
    {
        $response = $this->postJson('/api/v1/logout');

        $response->assertStatus(401);
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    private function makeActiveEmployee(): User
    {
        $user = User::factory()->create(['password' => Hash::make('password')]);
        $user->role = 'employee';
        $user->is_active = true;
        $user->save();

        return $user;
    }
}
