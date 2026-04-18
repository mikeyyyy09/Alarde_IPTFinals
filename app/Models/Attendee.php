<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendee extends Model
{
    /** @use HasFactory<\Database\Factories\AttendeeFactory> */
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'name',
        'email',
        'phone',
        'company',
        'job_title',
        'notes',
        'badge_number',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function getEventAttribute()
    {
        return $this->registration->event;
    }
}
