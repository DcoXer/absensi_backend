<?php

namespace Tests\Feature\Api\Attendance;

use App\Models\Attendance;
use App\Models\OfficeLocation;
use App\Models\User;
use App\Services\FaceVerificationService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CheckOutTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mockFaceVerification(match: true);
    }

    public function test_check_out_after_check_in_returns_201(): void
    {
        $user = $this->makeEmployeeWithFacePhoto();
        $location = $this->makeOfficeLocation();

        // Pre-existing check-in record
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
            ->postJson('/api/v1/attendance/check-out', [
                'office_location_id' => $location->id,
                'photo' => $this->minimalJpegBase64(),
                'latitude' => $location->latitude,
                'longitude' => $location->longitude,
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'type' => 'check_out',
        ]);
    }

    public function test_check_out_without_prior_check_in_returns_422(): void
    {
        $user = $this->makeEmployeeWithFacePhoto();
        $location = $this->makeOfficeLocation();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/attendance/check-out', [
                'office_location_id' => $location->id,
                'photo' => $this->minimalJpegBase64(),
                'latitude' => $location->latitude,
                'longitude' => $location->longitude,
            ]);

        $response->assertStatus(422)
            ->assertJsonPath('status', 'error');
    }

    public function test_duplicate_check_out_returns_422(): void
    {
        $user = $this->makeEmployeeWithFacePhoto();
        $location = $this->makeOfficeLocation();

        foreach (['check_in', 'check_out'] as $type) {
            Attendance::create([
                'user_id' => $user->id,
                'office_location_id' => $location->id,
                'type' => $type,
                'photo' => 'placeholder.jpg',
                'latitude' => $location->latitude,
                'longitude' => $location->longitude,
                'is_face_verified' => true,
                'is_location_verified' => true,
            ]);
        }

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/attendance/check-out', [
                'office_location_id' => $location->id,
                'photo' => $this->minimalJpegBase64(),
                'latitude' => $location->latitude,
                'longitude' => $location->longitude,
            ]);

        $response->assertStatus(422)
            ->assertJsonPath('status', 'error');
    }

    public function test_check_out_without_auth_returns_401(): void
    {
        $location = $this->makeOfficeLocation();

        $response = $this->postJson('/api/v1/attendance/check-out', [
            'office_location_id' => $location->id,
            'photo' => $this->minimalJpegBase64(),
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
        ]);

        $response->assertStatus(401);
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    private function makeEmployeeWithFacePhoto(): User
    {
        $user = User::factory()->create();
        $user->role = 'employee';
        $user->is_active = true;
        $user->face_photo = storage_path('app/private/faces/placeholder.jpg');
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

    private function mockFaceVerification(bool $match): void
    {
        $this->mock(FaceVerificationService::class, function ($mock) use ($match) {
            $mock->shouldReceive('verify')
                ->andReturn([
                    'match' => $match,
                    'confidence' => $match ? 0.85 : 0.3,
                    'distances' => [],
                ]);
        });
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
