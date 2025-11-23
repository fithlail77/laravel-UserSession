<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurahHujan extends Model
{
    use HasFactory;

    protected $table = 'curah_hujan';
    protected $fillable = ['pt','dates','estate','divisi','ch'];
    protected $casts = [
        'dates' => 'date',
        'ch' => 'decimal:2',
    ];
}
