<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    protected $table = 'component';

    protected $fillable = [
        'id',
        'id_at',
        'component',
        'manufacturer',
        'ac_type',
        'part_number',
        'serial_number',
        'category',
        'status',
        'image_path', // Tambahkan ini
    ];
}
