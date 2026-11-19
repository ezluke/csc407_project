<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterForEventRequest;
use App\Models\Contact;
use App\Models\Event;
use App\Models\EventParticipant;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $events = Event::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    foreach (['Event_ID', 'Event_Title', 'Event_Description', 'Event_Start_Date', 'Event_End_Date'] as $column) {
                        $query->orWhere($column, 'like', "%{$search}%");
                    }
                });
            })
            ->orderByDesc('Event_Start_Date')
            ->paginate(25)
            ->withQueryString();

        return view('events.index', compact('events', 'search'));
    }

    public function create(Contact $contact)
    {
        $events = Event::query()->orderByDesc('Event_Start_Date')->get();

        return view('events.create', compact('contact', 'events'));
    }

    public function store(RegisterForEventRequest $request, Contact $contact)
    {
        EventParticipant::firstOrCreate([
            'Event_ID' => $request->integer('Event_ID'),
            'Contact_ID' => $contact->getKey(),
        ]);

        return redirect()->route('people.show', $contact)->with('success', 'The person was registered for the event.');
    }
}
