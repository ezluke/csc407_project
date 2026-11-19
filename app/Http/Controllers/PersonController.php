<?php

namespace App\Http\Controllers;

use App\Models\Contact;

class PersonController extends Controller
{
    public function show(Contact $contact)
    {
        $contact->load([
            'household',
            'donations' => fn ($query) => $query->latest('Donation_Date'),
            'eventParticipants.event' => fn ($query) => $query->latest('Event_Start_Date'),
        ]);

        return view('people.show', compact('contact'));
    }
}
