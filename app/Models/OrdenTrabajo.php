<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenTrabajo extends Model
{
    use HasFactory;

    protected $table = 'orden_trabajo';

    protected $primaryKey = 'id_orden_trabajo';

    protected $fillable = [
        'solicitud_id',
        'tienda_id',
        'prioridad_id',
        'tipo_traslado_id',
        'tecnico_id',
        'numero_ticket',
        'imagen_solicitud_path',
        'tipolabor_id',
        'estado',
    ];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class, 'solicitud_id');
    }

    public function tienda()
    {
        return $this->belongsTo(Tienda::class, 'tienda_id');
    }

    public function prioridad()
    {
        return $this->belongsTo(Prioridad::class, 'prioridad_id');
    }

    public function tipoTraslado()
    {
        return $this->belongsTo(TipoTraslado::class, 'tipo_traslado_id');
    }

    public function tecnico()
    {
        return $this->belongsTo(Tecnico::class, 'tecnico_id');
    }

    public function tipoLabor()
    {
        return $this->belongsTo(Tipolabore::class, 'tipolabor_id');
    }
}
