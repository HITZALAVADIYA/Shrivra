<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Event model representing an event in the system.
 *
 * This model handles event data including title, description, location,
 * date/time, and relationships with users (manager and participants).
 */
class Event extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'manager_id',
        'unique_code',
        'location',
        'latitude',
        'longitude',
        'event_date',
        'event_time',
        'category',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'event_date' => 'date',
    ];

    /**
     * Get the event time attribute formatted as Carbon instance.
     *
     * @param string|null $value The raw time value from database
     * @return \Carbon\Carbon|null The formatted Carbon instance or null
     */
    public function getEventTimeAttribute($value)
    {
        if (!$value) {
            return null;
        }

        // Try H:i:s first, then H:i
        try {
            return \Carbon\Carbon::createFromFormat('H:i:s', $value);
        } catch (\Carbon\Exceptions\InvalidFormatException $e) {
            try {
                return \Carbon\Carbon::createFromFormat('H:i', $value);
            } catch (\Carbon\Exceptions\InvalidFormatException $e) {
                return null;
            }
        }
    }

    /**
     * Get the manager (user) who created this event.
     *
     * @return BelongsTo The relationship to the User model
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Get the users who have joined this event.
     *
     * @return BelongsToMany The relationship to the User model
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
}
