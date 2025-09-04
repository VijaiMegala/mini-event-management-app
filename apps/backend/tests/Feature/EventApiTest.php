<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Event;
use App\Models\Attendee;

class EventApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_event()
    {
        $eventData = [
            'name' => 'Test Event',
            'location' => 'Test Location',
            'start_time' => now()->addDays(7)->toISOString(),
            'end_time' => now()->addDays(7)->addHours(3)->toISOString(),
            'max_capacity' => 100
        ];

        $response = $this->postJson('/api/events', $eventData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'name',
                        'location',
                        'start_time',
                        'end_time',
                        'max_capacity',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $this->assertDatabaseHas('events', [
            'name' => 'Test Event',
            'location' => 'Test Location',
            'max_capacity' => 100
        ]);
    }

    public function test_can_list_upcoming_events()
    {
        // Create past event (should not appear)
        Event::factory()->create([
            'start_time' => now()->subDays(1),
            'end_time' => now()->subHours(1)
        ]);

        // Create upcoming event
        $upcomingEvent = Event::factory()->create([
            'start_time' => now()->addDays(1),
            'end_time' => now()->addDays(1)->addHours(3)
        ]);

        $response = $this->getJson('/api/events');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => [
                            'id',
                            'name',
                            'location',
                            'start_time',
                            'end_time',
                            'max_capacity',
                            'attendees_count'
                        ]
                    ]
                ]);

        $this->assertCount(1, $response->json('data'));
        $this->assertEquals($upcomingEvent->id, $response->json('data.0.id'));
    }

    public function test_can_register_attendee()
    {
        $event = Event::factory()->create([
            'max_capacity' => 10
        ]);

        $attendeeData = [
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ];

        $response = $this->postJson("/api/events/{$event->id}/register", $attendeeData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'event_id',
                        'name',
                        'email',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $this->assertDatabaseHas('attendees', [
            'event_id' => $event->id,
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ]);
    }

    public function test_cannot_register_duplicate_email()
    {
        $event = Event::factory()->create();
        
        // Register first attendee
        Attendee::create([
            'event_id' => $event->id,
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ]);

        // Try to register same email again
        $attendeeData = [
            'name' => 'Jane Doe',
            'email' => 'john@example.com'
        ];

        $response = $this->postJson("/api/events/{$event->id}/register", $attendeeData);

        $response->assertStatus(400)
                ->assertJson([
                    'success' => false,
                    'message' => 'Email already registered for this event'
                ]);
    }

    public function test_cannot_exceed_capacity()
    {
        $event = Event::factory()->create(['max_capacity' => 1]);
        
        // Register first attendee
        Attendee::create([
            'event_id' => $event->id,
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ]);

        // Try to register second attendee
        $attendeeData = [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com'
        ];

        $response = $this->postJson("/api/events/{$event->id}/register", $attendeeData);

        $response->assertStatus(400)
                ->assertJson([
                    'success' => false,
                    'message' => 'Event is at full capacity'
                ]);
    }

    public function test_can_get_event_attendees()
    {
        $event = Event::factory()->create();
        
        // Create attendees
        Attendee::create([
            'event_id' => $event->id,
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ]);
        
        Attendee::create([
            'event_id' => $event->id,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com'
        ]);

        $response = $this->getJson("/api/events/{$event->id}/attendees");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'event',
                        'attendees' => [
                            '*' => [
                                'id',
                                'event_id',
                                'name',
                                'email',
                                'created_at',
                                'updated_at'
                            ]
                        ],
                        'total_attendees',
                        'available_capacity'
                    ]
                ]);

        $this->assertCount(2, $response->json('data.attendees'));
        $this->assertEquals(2, $response->json('data.total_attendees'));
    }

    public function test_validation_errors()
    {
        $response = $this->postJson('/api/events', []);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'errors' => [
                        'name',
                        'location',
                        'start_time',
                        'end_time',
                        'max_capacity'
                    ]
                ]);
    }
}
