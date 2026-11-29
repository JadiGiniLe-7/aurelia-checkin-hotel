<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class Booking extends Model
{
    protected $primaryKey = 'id_booking';

    protected $fillable = [
        'booking_code', 'id_guest', 'id_room', 'id_user',
        'check_in', 'check_out', 'number_of_guests', 'total_price', 'status',
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'total_price' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            if (empty($booking->booking_code)) {
                $booking->booking_code = 'BK-' . strtoupper(uniqid());
            }

            // Auto-calculate total_price
            if ($booking->id_room && $booking->check_in && $booking->check_out) {
                $room = Room::with('roomType')->find($booking->id_room);
                $nights = Carbon::parse($booking->check_in)->diffInDays(Carbon::parse($booking->check_out));
                $booking->total_price = $nights * $room->roomType->price_per_night;
            }
        });
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class, 'id_guest', 'id_guest');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'id_room', 'id_room');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'id_booking', 'id_booking');
    }

    public function getNightsAttribute(): int
    {
        return $this->check_in->diffInDays($this->check_out);
    }
}
