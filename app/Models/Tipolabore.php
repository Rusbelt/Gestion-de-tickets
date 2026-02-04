<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipolabore extends Model
{
    use HasFactory;
    protected $table = 'tipolabores';

    protected $fillable = [
        'descripcion',
    ];
}
