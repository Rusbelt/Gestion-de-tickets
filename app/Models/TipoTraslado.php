<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoTraslado extends Model
{
    use HasFactory;
    protected $table = 'tipo_traslados';

    protected $fillable = ['descripcion'];
}
