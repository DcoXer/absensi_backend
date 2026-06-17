<?php

namespace Tests\Feature\Api\Attendance;

use App\Models\Attendance;
use App\Models\OfficeLocation;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class HistoryTest extends TestCase
{
    use LazilyRefreshDatabase;

    // ── GET /api/v1/attendance/today ───────────────────────────────────────

    public function test_today_without_check_in_returns_null_check_in(): void
    {
        $user = $this->makeEmployee();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/attendance/today');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.check_in', null)
            ->assertJsonPath('data.check_out', null);
    }

    public function test_today_after_check_in_returns_check_in_data(): void
    {
        $user = $this->makeEmployee();
        $location = $this->makeOfficeLocation();

        Attendance::create([
            'user_id' => $user->id,
            'office_location_id' => $location->id,
            'type' => 'check_in',
            'photo' => 'placeholder.jpg',
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
            'is_face_verified' => true,
            'is_location_verified' => true,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/attendance/today');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.check_in.type', 'check_in');
    }

    // ── GET /api/v1/attendance/history ─────────────────────────────────────

    public function test_history_returns_only_own_records(): void
    {
        $user1 = $this->makeEmployee();
        $user2 = $this->makeEmployee();
        $location = $this->makeOfficeLocation();

        // Create a check-in for user1
        Attendance::create([
            'user_id' => $user1->id,
            'office_location_id' => $location->id,
            'type' => 'check_in',
            'photo' => 'placeholder.jpg',
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
            'is_face_verified' => true,
            'is_location_verified' => true,
        ]);

        // Create a check-in for user2
        Attendance::create([
            'user_id' => $user2->id,
            'office_location_id' => $location->id,
            'type' => 'check_in',
            'photo' => 'placeholder.jpg',
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
            'is_face_verified' => true,
            'is_location_verified' => true,
        ]);

        // User2 should only see their own records
        $response = $this->actingAs($user2, 'sanctum')
            ->getJson('/api/v1/attendance/history');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $items = $response->json('data.data');
        $this->assertCount(1, $items);

        // Verify user_id in the nested check_in
        $this->assertEquals($user2->id, $items[0]['check_in']['user_id']);
    }

    public function test_today_without_auth_returns_401(): void
    {
        $response = $this->getJson('/api/v1/attendance/today');

        $response->assertStatus(401);
    }

    public function test_history_without_auth_returns_401(): void
    {
        $response = $this->getJson('/api/v1/attendance/history');

        $response->assertStatus(401);
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    private function makeEmployee(): User
    {
        $user = User::factory()->create();
        $user->role = 'employee';
        $user->is_active = true;
        $user->save();

        return $user;
    }

    private function makeOfficeLocation(): OfficeLocation
    {
        return OfficeLocation::create([
            'name' => 'Kantor Pusat',
            'latitude' => -6.2000,
            'longitude' => 106.8000,
            'radius_meters' => 100,
            'is_active' => true,
        ]);
    }
}
