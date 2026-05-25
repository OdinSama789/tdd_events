<?php

namespace Tests\Feature;

use Tests\TestCase;

class CreateEventTest extends TestCase
{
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
    }
}