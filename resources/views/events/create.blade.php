@extends('layouts.app')

@section('title', 'Register for an event | CHMS Lite')

@section('content')
    <p><a href="{{ route('people.show', $contact) }}">← Back to person</a></p>
    <div class="page-heading"><div><h1>Register for an event</h1><p class="muted">{{ trim($contact->First_Name . ' ' . $contact->Last_Name) }}</p></div></div>
    <form class="card form-card" method="POST" action="{{ route('events.store', $contact) }}">
        @csrf
        <label for="event">Event</label>
        <select id="event" name="Event_ID" required>
            <option value="">Select an event</option>
            @foreach ($events as $event)
                <option value="{{ $event->Event_ID }}" @selected(old('Event_ID') == $event->Event_ID)>{{ $event->Event_Title }} — {{ $event->Event_Start_Date?->format('M j, Y g:i A') }}</option>
            @endforeach
        </select>
        <button class="button" type="submit">Register</button>
    </form>
@endsection
