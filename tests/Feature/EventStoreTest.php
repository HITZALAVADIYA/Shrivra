<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventStoreTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that an authenticated admin can create an event successfully.
     */
    public function test_manager_can_create_event(): void
    {
        // Create an admin user
        $manager = User::factory()->create([
            'role' => 'admin',
        ]);

        // Event data
        $eventData = [
            'title' => 'Test Event',
            'description' => 'This is a test event description',
            'category' => 'workshop',
            'event_date' => '2024-12-25',
            'event_time' => '14:30',
            'location' => 'Test Location',
            'latitude' => 12.3456,
            'longitude' => 78.9012,
        ];

        // Act as the admin and make the request
        $response = $this->actingAs($manager)
            ->post(route('admin.event.store'), $eventData);

        // Assert redirect to dashboard
        $response->assertRedirect(route('admin.dashboard'));

        // Assert success message in session
        $response->assertSessionHas('success');

        // Assert event was created in database
        $this->assertDatabaseHas('events', [
            'title' => 'Test Event',
            'description' => 'This is a test event description',
            'category' => 'workshop',
            'event_date' => '2024-12-25 00:00:00', // Date stored as datetime
            'event_time' => '14:30',
            'location' => 'Test Location',
            'latitude' => 12.3456,
            'longitude' => 78.9012,
            'manager_id' => $manager->id,
        ]);

        // Assert unique code was generated
        $event = Event::where('title', 'Test Event')->first();
        $this->assertNotNull($event->unique_code);
        $this->assertEquals(8, strlen($event->unique_code));
    }

    /**
     * Test that event creation fails with invalid data.
     */
    public function test_event_creation_fails_with_invalid_data(): void
    {
        $manager = User::factory()->create([
            'role' => 'admin',
        ]);

        // Invalid data - missing required fields
        $invalidData = [
            'title' => '', // Empty title
            'description' => '', // Empty description
        ];

        $response = $this->actingAs($manager)
            ->from(route('admin.event.add'))
            ->post(route('admin.event.store'), $invalidData);

        // Assert redirect back to form
        $response->assertRedirect(route('admin.event.add'));

        // Assert validation errors
        $response->assertSessionHasErrors(['title', 'description']);

        // Assert no event was created
        $this->assertDatabaseMissing('events', [
            'title' => '',
        ]);
    }

    /**
     * Test that non-manager users cannot create events.
     */
    public function test_non_manager_cannot_create_event(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $eventData = [
            'title' => 'Test Event',
            'description' => 'This is a test event description',
        ];

        $response = $this->actingAs($user)
            ->post(route('admin.event.store'), $eventData);

        // Should redirect or return unauthorized
        $response->assertStatus(403); // Forbidden
    }

    /**
     * Test that unauthenticated users cannot create events.
     */
    public function test_unauthenticated_user_cannot_create_event(): void
    {
        $eventData = [
            'title' => 'Test Event',
            'description' => 'This is a test event description',
        ];

        $response = $this->post(route('admin.event.store'), $eventData);

        // Should redirect to login
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that event creation handles database errors gracefully.
     */
    public function test_event_creation_handles_database_errors(): void
    {
        $manager = User::factory()->create([
            'role' => 'admin',
        ]);

        // We'll test this by temporarily disconnecting from database
        // or by using a transaction rollback. For now, skip this test
        // as mocking Eloquent models in Laravel tests requires additional setup
        $this->markTestSkipped('Database error handling test requires additional mocking setup');
    }
}
