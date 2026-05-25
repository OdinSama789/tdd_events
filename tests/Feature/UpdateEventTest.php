<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_update_event(): void
    {
        $event = Event::create([
            'name'=>'Evento viejo',
            'feature'=>'imagen.jpg',
            'date'=>'2026-05-25',
            'time'=>'10:00',
            'location'=>'Abancay'
        ]);

        $response = $this->put("/events/{$event->id}",[
            'name'=>'Evento nuevo'
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('events',[
            'name'=>'Evento nuevo'
        ]);
    }
}
