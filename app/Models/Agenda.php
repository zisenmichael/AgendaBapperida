<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $fillable = [
        'name',
        'lokasi',
        'deskripsi',
        'tanggal',
        'waktu',
        'waktu_selesai',
        'created_by',
        'updated_by'
    ];
}
