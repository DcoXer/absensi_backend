<?php

namespace Tests\Feature\Api\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EmployeeActivationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_activate_pending_employee(): void
    {
        $admin = $this->makeAdmin();
        $employee = $this->makeInactiveEmployee();

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/admin/employees/{$employee->id}/activate");

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'is_active' => true,
        ]);
    }

    public function test_admin_cannot_activate_user_with_admin_role(): void
    {
        $admin = $this->makeAdmin();
        $anotherAdmin = $this->makeAdmin();

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/admin/employees/{$anotherAdmin->id}/activate");

        $response->assertStatus(422)
            ->assertJsonPath('status', 'error');
    }

    public function test_non_admin_cannot_access_activation_endpoint(): void
    {
        $employee = $this->makeInactiveEmployee();
        $employee->is_active = true;
        $employee->save();

        $target = $this->makeInactiveEmployee();

        $response = $this->actingAs($employee, 'sanctum')
            ->putJson("/api/v1/admin/employees/{$target->id}/activate");

        $response->assertStatus(403);
    }

    public function test_activating_already_active_employee_is_idempotent(): void
    {
        $admin = $this->makeAdmin();
        $employee = $this->makeInactiveEmployee();
        $employee->is_active = true;
        $employee->save();

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/admin/employees/{$employee->id}/activate");

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'is_active' => true,
        ]);
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    private function makeAdmin(): User
    {
        $user = User::factory()->create();
        $user->role = 'admin';
        $user->is_active = true;
        $user->save();

        return $user;
    }

    private function makeInactiveEmployee(): User
    {
        $user = User::factory()->create();
        $user->role = 'employee';
        $user->is_active = false;
        $user->save();

        return $user;
    }
}
