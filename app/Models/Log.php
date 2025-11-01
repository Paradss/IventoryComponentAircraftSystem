<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $table = 'log';

    protected $fillable = [
        'id',
        'id_user',
        'id_component',
        'component',
        'part_number',
        'serial_number',
        'category',
        'in_out',
        'from_to',
    ];
}
