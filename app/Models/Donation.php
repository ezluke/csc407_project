<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    protected $table = 'donations';

    protected $primaryKey = 'Donation_ID';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'Donation_Amount' => 'decimal:2',
            'Donation_Date' => 'datetime',
        ];
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'Donor_ID', 'Donor_ID');
    }
}
