<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function store()
    {
        Event::create([
            'name'=>'Evento Winner',
            'feature'=>'imagen.jpg',
            'date'=>'2026-05-25',
            'time'=>'10:00',
            'location'=>'Abancay'
        ]);

        return redirect('/');
    }

    public function index()
    {
        $events = Event::all();

        return view('events.index', compact('events'));
    }

    public function update(Event $event)
    {
        $event->update([
            'name' => request('name')
        ]);

        return response()->json([
            'message' => 'Evento actualizado'
        ], 200);
    }
    public function destroy(Event $event)
    {
        $event->delete();

        return response()->noContent();
    }
}