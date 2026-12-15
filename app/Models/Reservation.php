<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = ['car_id', 'type', 'name', 'phone', 'email', 'color_choice', 'message', 'status'];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}
