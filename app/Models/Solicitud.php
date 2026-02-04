<?php
/// app/Models/Solicitud.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    use HasFactory;

    protected $table = 'solicitudes';
    protected $primaryKey = 'id_solicitud';

    protected $fillable = [
        'id_tienda',
        'id_prioridad',
        'id_tipo_traslado',
        'numero_ticket',
        'imagen_solicitud_path',
        'id_tipolabores',
        'estado',
    ];

    public function tienda()
    {
        return $this->belongsTo(Tienda::class, 'id_tienda');
    }

   public function prioridad()
    {
        return $this->belongsTo(Prioridad::class, 'id_prioridad');
    }

    public function tipoTraslado()
    {
        return $this->belongsTo(TipoTraslado::class, 'id_tipo_traslado');
    }

    public function tipoLabores()
    {
        return $this->belongsTo(TipoLabore::class, 'id_tipolabores');
    }
}
