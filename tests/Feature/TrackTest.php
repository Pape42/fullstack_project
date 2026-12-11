<?php

namespace Tests\Feature;

use App\Models\Track;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_a_track(): void
    {
        $admin = User::factory()->create(['admin' => true]);
        $track = Track::factory()->create();

        $response = $this->actingAs($admin)->delete(route('tracks.destroy', $track->uuid));

        $response->assertRedirect(route('tracks.index'));
        $this->assertModelMissing($track);
    }

    public function test_user_cannot_delete_a_track(): void
    {
        $user = User::factory()->create();
        $track = Track::factory()->create();

        $response = $this->actingAs($user)->delete(route('tracks.destroy', $track->uuid));

        $response->assertForbidden();
        $this->assertModelExists($track);
    }

    public function test_guest_cannot_delete_a_track(): void
    {
        $track = Track::factory()->create();

        $response = $this->delete(route('tracks.destroy', $track->uuid));

        $response->assertRedirect(route('login'));
        $this->assertModelExists($track);
    }
}
