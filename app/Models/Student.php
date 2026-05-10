<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    protected $fillable = [
        'nama',
        'kelas',
        'ekskul',
        'hari_latihan',
        'status_keaktifan',
    ];

    protected $casts = [
        'status_keaktifan' => 'boolean',
    ];
}


