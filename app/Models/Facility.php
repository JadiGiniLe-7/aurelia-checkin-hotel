<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facility extends Model
{
    protected $primaryKey = 'id_facility';

    protected $fillable = ['name', 'icon'];

    public function rooms(): BelongsToMany
    {
        return $this->belongsToMany(Room::class, 'room_facilities', 'id_facility', 'id_room')
            ->withTimestamps();
    }

    public function roomFacilities(): HasMany
    {
        return $this->hasMany(RoomFacility::class, 'id_facility', 'id_facility');
    }
}
