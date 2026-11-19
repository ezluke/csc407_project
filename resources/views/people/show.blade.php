@extends('layouts.app')

@section('title', trim($contact->First_Name . ' ' . $contact->Last_Name) . ' | CHMS Lite')

@section('content')
    <p><a href="{{ route('people.index') }}">← Back to people</a></p>
    <div class="page-heading">
        <div>
            <h1>{{ trim($contact->First_Name . ' ' . $contact->Last_Name) }}</h1>
            <p class="muted">{{ $contact->Contact_Status ?? 'Status not provided' }}</p>
        </div>
        <div class="button-row">
            <a class="button" href="{{ route('events.create', $contact) }}">Register for event</a>
            <a class="button secondary" href="{{ route('donations.create', $contact) }}">Record donation</a>
        </div>
    </div>

    <section class="detail-grid">
        <div class="card">
            <h2>Contact information</h2>
            <dl>
                <dt>Date of birth</dt><dd>{{ $contact->Date_of_Birth?->format('M j, Y') ?? '—' }}</dd>
                <dt>Gender</dt><dd>{{ $contact->Gender ?? '—' }}</dd>
                <dt>Marital status</dt><dd>{{ $contact->Marital_Status ?? '—' }}</dd>
                <dt>Email</dt><dd>{{ $contact->Email_address ?? '—' }}</dd>
                <dt>Mobile phone</dt><dd>{{ $contact->Mobile_Phone ?? '—' }}</dd>
            </dl>
        </div>
        <div class="card">
            <h2>Household</h2>
            @if ($contact->household)
                <p><strong>{{ $contact->household->Household_Name }}</strong></p>
                <p>{{ $contact->household->Address_Line_1 }}<br>{{ $contact->household->City }}, {{ $contact->household->State }} {{ $contact->household->Zip_Code }}</p>
                <p>{{ $contact->household->Home_Phone }}</p>
            @else
                <p class="muted">No household information.</p>
            @endif
        </div>
    </section>

    <section class="card">
        <h2>Event history</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Event</th><th>Start</th><th>End</th></tr></thead>
                <tbody>
                    @forelse ($contact->eventParticipants as $participant)
                        <tr>
                            <td>{{ $participant->event?->Event_Title ?? 'Unknown event' }}</td>
                            <td>{{ $participant->event?->Event_Start_Date?->format('M j, Y g:i A') ?? '—' }}</td>
                            <td>{{ $participant->event?->Event_End_Date?->format('M j, Y g:i A') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No event history.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <h2>Donation history</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Date</th><th>Amount</th></tr></thead>
                <tbody>
                    @forelse ($contact->donations as $donation)
                        <tr>
                            <td>{{ $donation->Donation_Date?->format('M j, Y') ?? '—' }}</td>
                            <td>${{ number_format((float) $donation->Donation_Amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2">No donation history.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
