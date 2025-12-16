<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Concert extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'artist',
        'date',
        'time',
        'venue',
        'total_rows',
        'seats_per_row',
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime',
    ];

    public function seats()
    {
        return $this->hasMany(Seat::class);
    }

    public function availableSeats()
    {
        return $this->hasMany(Seat::class)->where('is_booked', false);
    }

    public function bookedSeats()
    {
        return $this->hasMany(Seat::class)->where('is_booked', true);
    }
}
