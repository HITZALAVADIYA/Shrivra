<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventUpdateTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function manager_can_update_own_event()
    {
        // Create an admin user
        $manager = User::factory()->create(['role' => 'admin']);

        // Create an event for the manager
        $event = Event::factory()->create(['manager_id' => $manager->id]);

        // New data to update
        $updateData = [
            'title' => 'Updated Event Title',
            'description' => 'Updated description',
            'category' => 'meeting',
            'event_date' => '2024-12-31',
            'event_time' => '14:30',
            'location' => 'Updated Location',
            'latitude' => 12.345,
            'longitude' => 67.890,
        ];

        // Act as the admin and submit the update request
        $response = $this->actingAs($manager)
            ->put(route('admin.event.update', $event), $updateData);

        // Assert redirect to dashboard with success message
        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success', '✅ Event Edited Successfully! 🎉');

        // Assert the event was updated in the database
        $event->refresh();
        $this->assertEquals('Updated Event Title', $event->title);
        $this->assertEquals('Updated description', $event->description);
        $this->assertEquals('meeting', $event->category);
        $this->assertEquals('2024-12-31', $event->event_date->format('Y-m-d'));
        $this->assertEquals('14:30', $event->event_time->format('H:i'));
        $this->assertEquals('Updated Location', $event->location);
        $this->assertEquals(12.345, $event->latitude);
        $this->assertEquals(67.890, $event->longitude);
    }

    /** @test */
    public function non_manager_cannot_update_event()
    {
        // Create a regular user
        $user = User::factory()->create(['role' => 'user']);

        // Create an event for another admin
        $manager = User::factory()->create(['role' => 'admin']);
        $event = Event::factory()->create(['manager_id' => $manager->id]);

        // Try to update as regular user
        $response = $this->actingAs($user)
            ->put(route('admin.event.update', $event), [
                'title' => 'Hacked Title',
            ]);

        // Should be forbidden
        $response->assertForbidden();
    }

    /** @test */
    public function update_fails_with_invalid_data()
    {
        // Create an admin user
        $manager = User::factory()->create(['role' => 'admin']);

        // Create an event for the manager
        $event = Event::factory()->create(['manager_id' => $manager->id]);

        // Submit invalid data (missing required title)
        $response = $this->actingAs($manager)
            ->put(route('admin.event.update', $event), [
                'description' => 'Valid description',
                // Missing title
            ]);

        // Should redirect back with errors
        $response->assertRedirect()
            ->assertSessionHasErrors('title');
    }
}
