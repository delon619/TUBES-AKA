<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'concert_id',
        'row_label',
        'seat_number',
        'is_booked',
        'booked_by',
    ];

    protected $casts = [
        'is_booked' => 'boolean',
    ];

    public function concert()
    {
        return $this->belongsTo(Concert::class);
    }

    public function getSeatCodeAttribute()
    {
        return $this->row_label . $this->seat_number;
    }
}
