<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReadEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_read_events(): void
    {
        Event::create([
            'name'=>'Evento Winner',
            'feature'=>'imagen.jpg',
            'date'=>'2026-05-25',
            'time'=>'10:00',
            'location'=>'Abancay'
        ]);

        $response = $this->get('/events');

        $response->assertSee('Evento Winner');
    }
}