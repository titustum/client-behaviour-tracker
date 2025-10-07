<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BehaviourReport extends Model
{
    // In App\Models\BehaviourReport
    protected $fillable = [
        'client_id',
        'user_id', // 👈 must be here
        'report_date',
        'behaviour_occurred',
        'time_of_day',
        'location',
        'location_other',
        'behaviour_type',
        'behaviour_type_other',
        'trigger',
        'trigger_other',
        'outcome',
        'outcome_other',
        'overnight_status',
        'overnight_notes',
    ];

    protected $casts = [
        'report_date' => 'date',
        'behaviour_occurred' => 'boolean',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
