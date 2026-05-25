<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_event(): void
    {
        $response = $this->post('/events',[
            'name'=>'Evento Winner',
            'feature'=>'imagen.jpg',
            'date'=>'2026-05-25',
            'time'=>'10:00',
            'location'=>'Abancay'
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('events',[
            'name'=>'Evento Winner'
        ]);
    }
}