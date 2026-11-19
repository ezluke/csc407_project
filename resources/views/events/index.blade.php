@extends('layouts.app')

@section('title', 'Events | CHMS Lite')

@section('content')
    <div class="page-heading"><div><h1>Events</h1><p class="muted">Browse the event schedule.</p></div></div>
    <form class="search-form" method="GET" action="{{ route('events.index') }}">
        <label for="events-search">Search all event fields</label>
        <input id="events-search" name="search" value="{{ $search }}" placeholder="Type to search..." oninput="this.form.submit()">
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Description</th><th>Starts</th><th>Ends</th></tr></thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td>{{ $event->Event_Title ?? 'Untitled event' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($event->Event_Description ?? '—', 100) }}</td>
                        <td>{{ $event->Event_Start_Date?->format('M j, Y g:i A') ?? '—' }}</td>
                        <td>{{ $event->Event_End_Date?->format('M j, Y g:i A') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No events matched your search.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $events->links() }}
@endsection
