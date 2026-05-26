<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_delete_event(): void
    {
        $event = Event::create([
            'name'=>'Evento Winner',
            'feature'=>'imagen.jpg',
            'date'=>'2026-05-25',
            'time'=>'10:00',
            'location'=>'Abancay'
        ]);

        $response = $this->delete("/events/{$event->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('events',[
            'name'=>'Evento Winner'
        ]);
    }
}