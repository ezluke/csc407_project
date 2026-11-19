<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $table = 'events';

    protected $primaryKey = 'Event_ID';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'Event_Start_Date' => 'datetime',
            'Event_End_Date' => 'datetime',
        ];
    }

    public function participants(): HasMany
    {
        return $this->hasMany(EventParticipant::class, 'Event_ID', 'Event_ID');
    }
}
