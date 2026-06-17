<?php

namespace Tests\Feature\Api\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use LazilyRefreshDatabase;

    // ── POST /api/v1/register ──────────────────────────────────────────────

    public function test_register_with_valid_data_creates_employee_user(): void
    {
        $response = $this->postJson('/api/v1/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '08123456789',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => 'employee',
            'is_active' => false,
        ]);
    }

    public function test_register_with_duplicate_email_returns_422(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->postJson('/api/v1/register', [
            'name' => 'Another User',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '08111111111',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_register_with_missing_fields_returns_422(): void
    {
        $response = $this->postJson('/api/v1/register', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password', 'phone']);
    }

    public function test_register_cannot_set_role_to_admin_via_mass_assignment(): void
    {
        $response = $this->postJson('/api/v1/register', [
            'name' => 'Fake Admin',
            'email' => 'fakeadmin@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '08999999999',
            'role' => 'admin',
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('users', [
            'email' => 'fakeadmin@example.com',
            'role' => 'employee',
        ]);
    }

    public function test_register_cannot_set_is_active_true_via_mass_assignment(): void
    {
        $response = $this->postJson('/api/v1/register', [
            'name' => 'Active User',
            'email' => 'activeuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '08777777777',
            'is_active' => true,
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('users', [
            'email' => 'activeuser@example.com',
            'is_active' => false,
        ]);
    }

    // ── POST /api/v1/register/face ─────────────────────────────────────────

    public function test_register_face_with_valid_employee_id_returns_200(): void
    {
        $user = $this->makeEmployee();

        $response = $this->postJson('/api/v1/register/face', [
            'employee_id' => $user->employee_id,
            'photo' => $this->minimalJpegBase64(),
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success');
    }

    public function test_register_face_with_nonexistent_employee_id_returns_422(): void
    {
        $response = $this->postJson('/api/v1/register/face', [
            'employee_id' => 'EMP-NONEXISTENT-999',
            'photo' => $this->minimalJpegBase64(),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['employee_id']);
    }

    public function test_register_face_with_invalid_photo_returns_422(): void
    {
        $user = $this->makeEmployee();

        $response = $this->postJson('/api/v1/register/face', [
            'employee_id' => $user->employee_id,
            'photo' => 'not-valid-base64-image!!!',
        ]);

        $response->assertStatus(422);
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    private function makeEmployee(): User
    {
        $user = User::factory()->create(['employee_id' => 'EMP-'.fake()->unique()->numerify('########')]);
        $user->role = 'employee';
        $user->is_active = false;
        $user->save();

        return $user;
    }

    /**
     * Returns a minimal valid JPEG as a base64 string (1×1 white pixel).
     */
    private function minimalJpegBase64(): string
    {
        $image = imagecreatetruecolor(1, 1);
        imagecolorallocate($image, 255, 255, 255);

        ob_start();
        imagejpeg($image);
        $data = ob_get_clean();
        imagedestroy($image);

        return base64_encode($data);
    }
}
