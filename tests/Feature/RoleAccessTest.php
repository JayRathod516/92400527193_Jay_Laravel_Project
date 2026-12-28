<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    }

    public function test_user_cannot_open_admin_dashboard(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }
}
