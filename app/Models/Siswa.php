<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa'; // optional if table name is plural of model

    protected $fillable = [
        'nama',
        'umur',
        'nilai'
    ];
}