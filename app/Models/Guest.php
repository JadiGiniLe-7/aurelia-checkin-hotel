<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    protected $primaryKey = 'id_guest';

    protected $fillable = ['nik', 'name', 'phone', 'email'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'id_guest', 'id_guest');
    }
}
