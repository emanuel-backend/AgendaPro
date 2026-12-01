<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_access_user_management(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('admin.users'));

        $response->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_toggle_a_users_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['active' => false]);

        $response = $this->actingAs($admin)
            ->from(route('admin.users'))
            ->patch(route('admin.users.toggle', $user));

        $response->assertRedirect(route('admin.users'));
        $this->assertTrue($user->refresh()->active);
    }
}
