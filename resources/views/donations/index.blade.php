@extends('layouts.app')

@section('title', 'Donations | CHMS Lite')

@section('content')
    <div class="page-heading"><div><h1>Donations</h1><p class="muted">Review recorded donations.</p></div></div>
    <form class="search-form" method="GET" action="{{ route('donations.index') }}">
        <label for="donations-search">Search all donation fields</label>
        <input id="donations-search" name="search" value="{{ $search }}" placeholder="Type to search..." oninput="this.form.submit()">
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Donor ID</th><th>Amount</th><th>Date</th></tr></thead>
            <tbody>
                @forelse ($donations as $donation)
                    <tr>
                        <td>{{ $donation->Donor_ID }}</td>
                        <td>${{ number_format((float) $donation->Donation_Amount, 2) }}</td>
                        <td>{{ $donation->Donation_Date?->format('M j, Y') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">No donations matched your search.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $donations->links() }}
@endsection
