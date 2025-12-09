<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Visitor;

class Reservation extends Model
{
    protected $fillable = [
        'date',
        'time_slot',
    ];

    public function visitors()
    {
        return $this->hasMany(Visitor::class);
    }
}
