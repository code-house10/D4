<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    // We don't use RefreshDatabase here to preserve existing data, 
    // or we can use it if we want a clean slate. 
    // Given the context, let's just make sure we don't wipe the user's db if they have important data.
    // However, tests usually run in memory or a separate db. 
    // Let's assume standard Laravel testing setup.

    public function test_admin_can_access_dashboard()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
    }

    public function test_admin_can_access_services_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.services.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_access_areas_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.areas.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_access_posts_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.posts.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_access_media_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.media.index'));

        $response->assertStatus(200);
    }

    public function test_non_admin_cannot_access_admin_panel()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get('/admin');

        // Should be forbidden (403) or redirect (302) depending on middleware implementation
        // Assuming 'admin' middleware checks is_admin and aborts 403 or redirects.
        // Let's check middleware.
        $response->assertStatus(403);
    }
}
