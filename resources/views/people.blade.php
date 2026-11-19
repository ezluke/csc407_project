@extends('layouts.app')

@section('title', 'People | CHMS Lite')

@section('content')
    <div class="page-heading">
        <div>
            <h1>People</h1>
            <p class="muted">Browse and manage the people in the church database.</p>
        </div>
    </div>

    <form class="search-form" method="GET" action="{{ route('people.index') }}">
        <label for="people-search">Search all people fields</label>
        <input id="people-search" name="search" value="{{ $search }}" placeholder="Type to search..." oninput="this.form.submit()">
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Date of birth</th>
                    <th>Status</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contacts as $contact)
                    <tr>
                        <td>{{ trim($contact->First_Name . ' ' . $contact->Last_Name) }}</td>
                        <td>{{ $contact->Date_of_Birth?->format('M j, Y') ?? '—' }}</td>
                        <td>{{ $contact->Contact_Status ?? '—' }}</td>
                        <td>{{ $contact->Email_address ?? '—' }}</td>
                        <td>{{ $contact->Mobile_Phone ?? '—' }}</td>
                        <td class="actions">
                            <a href="{{ route('people.show', $contact) }}">View</a>
                            <a href="{{ route('events.create', $contact) }}">Register</a>
                            <a href="{{ route('donations.create', $contact) }}">Donate</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No people matched your search.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $contacts->links() }}
@endsection
