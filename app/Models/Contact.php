<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    protected $table = 'contacts';

    protected $primaryKey = 'Contact_ID';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'Date_of_Birth' => 'date',
        ];
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class, 'Household_ID', 'Household_ID');
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'Donor_ID', 'Donor_ID');
    }

    public function eventParticipants(): HasMany
    {
        return $this->hasMany(EventParticipant::class, 'Contact_ID', 'Contact_ID');
    }
}
