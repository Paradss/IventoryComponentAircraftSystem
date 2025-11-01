<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComponentOut extends Model
{
    protected $table = 'component_out';
    
    protected $fillable = [
        'id_user',
        'id_at',
        'id_component',
        'name_user',
        'component',
        'manufacturer',
        'ac_type',
        'part_number',
        'serial_number',
        'category',
        'status',
        'from_to'
    ];
}
