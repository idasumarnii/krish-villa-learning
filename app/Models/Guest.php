<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'country',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
