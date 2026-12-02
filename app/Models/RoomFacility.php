<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomFacility extends Model
{
    protected $table = 'room_facilities';

    protected $primaryKey = 'id_room_facility';

    protected $fillable = ['id_room', 'id_facility'];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'id_room', 'id_room');
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'id_facility', 'id_facility');
    }
}
