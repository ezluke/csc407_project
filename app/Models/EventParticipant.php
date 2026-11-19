<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventParticipant extends Model
{
    protected $table = 'event_participants';

    protected $primaryKey = 'Event_Participant_ID';

    public $timestamps = false;

    protected $guarded = [];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'Event_ID', 'Event_ID');
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'Contact_ID', 'Contact_ID');
    }
}
