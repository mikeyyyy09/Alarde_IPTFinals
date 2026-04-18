<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory;

    protected $fillable = [
        'venue_id',
        'name',
        'description',
        'start_date',
        'end_date',
        'capacity',
        'price',
        'image',
        'status',
        'qr_code',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'price' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($event) {
            if (empty($event->qr_code)) {
                $event->qr_code = 'event_' . uniqid();
            }
        });
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function getAvailableSeatsAttribute()
    {
        return $this->capacity - $this->registrations()->where('status', 'confirmed')->count();
    }
}
