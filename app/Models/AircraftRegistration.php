<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AircraftRegistration extends Model
{
    protected $table = 'aircraft_registration';

    protected $fillable = [
        'id_aircraft_type',
        'aircraft_type',
        'prefix_registration',
        'registration_code',
        'manufacture_serial_number',
        'aircraft_line_number',
        'aircraft_variable_number',
        'manufacture_date',
        'delivery_date',
        'cofa_validity',
        'cofr_validity',
        'owner',
        'lessor_servicer',
        'operator',
    ];
}

