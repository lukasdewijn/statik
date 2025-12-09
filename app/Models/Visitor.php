<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'subscription_number',
        'reservation_id',
    ];

    public function reservation()
    {
        return $this->belongsTo(
            Reservation::class);
    }
}
