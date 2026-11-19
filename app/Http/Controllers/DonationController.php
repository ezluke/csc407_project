<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDonationRequest;
use App\Models\Contact;
use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $donations = Donation::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    foreach (['Donation_ID', 'Donor_ID', 'Donation_Amount', 'Donation_Date'] as $column) {
                        $query->orWhere($column, 'like', "%{$search}%");
                    }
                });
            })
            ->orderByDesc('Donation_Date')
            ->paginate(25)
            ->withQueryString();

        return view('donations.index', compact('donations', 'search'));
    }

    public function create(Contact $contact)
    {
        return view('donations.create', compact('contact'));
    }

    public function store(StoreDonationRequest $request, Contact $contact)
    {
        abort_if($contact->Donor_ID === null, 422, 'This person is not configured as a donor.');

        Donation::create([
            'Donor_ID' => $contact->Donor_ID,
            'Donation_Amount' => $request->validated('Donation_Amount'),
            'Donation_Date' => $request->validated('Donation_Date'),
        ]);

        return redirect()->route('people.show', $contact)->with('success', 'The donation was recorded.');
    }
}
