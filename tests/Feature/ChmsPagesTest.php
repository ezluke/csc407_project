<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Event;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ChmsPagesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_people_events_and_donations_pages_render(): void
    {
        $contact = Contact::create([
            'First_Name' => 'Ada',
            'Last_Name' => 'Lovelace',
            'Contact_Status' => 'Active',
            'Donor_ID' => 1001,
        ]);
        Event::create([
            'Event_Title' => 'Community Dinner',
            'Event_Start_Date' => '2026-12-01 18:00:00',
        ]);

        $this->get('/')->assertRedirectToRoute('people.index');
        $this->get('/people?search=Ada')->assertOk()->assertSee('Ada')->assertSee('Lovelace');
        $this->get('/events?search=Community')->assertOk()->assertSee('Community Dinner');
        $this->get('/donations')->assertOk();
        $this->get("/people/{$contact->getKey()}")->assertOk()->assertSee('Contact information');
    }

    public function test_person_can_register_for_an_event_and_record_a_donation(): void
    {
        $contact = Contact::create([
            'First_Name' => 'Ada',
            'Last_Name' => 'Lovelace',
            'Donor_ID' => 1001,
        ]);
        $event = Event::create([
            'Event_Title' => 'Community Dinner',
            'Event_Start_Date' => '2026-12-01 18:00:00',
        ]);

        $this->post("/people/{$contact->getKey()}/register", [
            'Event_ID' => $event->getKey(),
        ])->assertRedirectToRoute('people.show', $contact);
        $this->assertDatabaseHas('event_participants', [
            'Event_ID' => $event->getKey(),
            'Contact_ID' => $contact->getKey(),
        ]);

        $this->post("/people/{$contact->getKey()}/donate", [
            'Donation_Amount' => '25.50',
            'Donation_Date' => '2026-11-18',
        ])->assertRedirectToRoute('people.show', $contact);
        $this->assertDatabaseHas('donations', [
            'Donor_ID' => 1001,
            'Donation_Amount' => 25.50,
            'Donation_Date' => '2026-11-18 00:00:00',
        ]);
    }

    public function test_registration_and_donation_forms_validate_input(): void
    {
        $contact = Contact::create([
            'First_Name' => 'Ada',
            'Last_Name' => 'Lovelace',
            'Donor_ID' => 1001,
        ]);

        $this->from("/people/{$contact->getKey()}/donate")
            ->post("/people/{$contact->getKey()}/donate", [])
            ->assertRedirect()
            ->assertSessionHasErrors(['Donation_Amount', 'Donation_Date']);

        $this->from("/people/{$contact->getKey()}/register")
            ->post("/people/{$contact->getKey()}/register", [])
            ->assertRedirect()
            ->assertSessionHasErrors(['Event_ID']);
    }
}
