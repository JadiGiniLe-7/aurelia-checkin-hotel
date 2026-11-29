<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $primaryKey = 'id_room';

    protected $fillable = ['room_number', 'id_room_type', 'status'];

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class, 'id_room_type', 'id_room_type');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'id_room', 'id_room');
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }
}
