<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomType extends Model
{
    protected $primaryKey = 'id_room_type';

    protected $fillable = ['name', 'capacity', 'price_per_night'];

    protected $casts = [
        'price_per_night' => 'decimal:2',
        'capacity' => 'integer',
    ];

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'id_room_type', 'id_room_type');
    }
}
