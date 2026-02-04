<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tecnico extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'tecnicos';

    // Clave primaria
    protected $primaryKey = 'id_tecnico';

    // Campos que pueden ser rellenados
    protected $fillable = [
        'tipo_documento',
        'numero_documento',
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'provincia',
        'telefono',
        'telefono_familiar',
        'email',
        'direccion',
    ];

    // Si no utilizas las columnas created_at y updated_at, descomenta la siguiente línea
    // public $timestamps = false;
}
