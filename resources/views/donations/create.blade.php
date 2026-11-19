@extends('layouts.app')

@section('title', 'Record a donation | CHMS Lite')

@section('content')
    <p><a href="{{ route('people.show', $contact) }}">← Back to person</a></p>
    <div class="page-heading"><div><h1>Record a donation</h1><p class="muted">{{ trim($contact->First_Name . ' ' . $contact->Last_Name) }}</p></div></div>
    <form class="card form-card" method="POST" action="{{ route('donations.store', $contact) }}">
        @csrf
        <label for="amount">Amount</label>
        <input id="amount" name="Donation_Amount" type="number" step="0.01" min="0.01" value="{{ old('Donation_Amount') }}" required>
        <label for="date">Donation date</label>
        <input id="date" name="Donation_Date" type="date" value="{{ old('Donation_Date', now()->format('Y-m-d')) }}" required>
        <button class="button" type="submit">Save donation</button>
    </form>
@endsection
