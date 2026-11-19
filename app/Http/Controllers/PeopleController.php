<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class PeopleController extends Controller
{
    //
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $contacts = Contact::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    foreach ([
                        'Contact_ID',
                        'Last_Name',
                        'First_Name',
                        'Date_of_Birth',
                        'Gender',
                        'Marital_Status',
                        'Contact_Status',
                        'Household_ID',
                        'Household_Position',
                        'Donor_ID',
                        'Email_address',
                        'Mobile_Phone',
                    ] as $column) {
                        $query->orWhere($column, 'like', "%{$search}%");
                    }
                });
            })
            ->orderBy('Last_Name')
            ->orderBy('First_Name')
            ->paginate(25)
            ->withQueryString();

        return view('people', compact('contacts', 'search'));
    }
}
