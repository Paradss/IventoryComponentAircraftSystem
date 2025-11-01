<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AircraftType extends Model
{
    use HasFactory;

    protected $table = 'aircraft_type';

    protected $fillable = [
        'manufacturer',
        'series',
        'max_takeoff_weight',
        'fuel_capacity',
        'wing_span',
        'model',
        'engine_type',
        'max_landing_weight',
        'range',
    ];
}

