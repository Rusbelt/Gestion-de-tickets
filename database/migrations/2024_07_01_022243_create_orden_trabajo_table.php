<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdenTrabajoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orden_trabajo', function (Blueprint $table) {
            $table->id('id_orden_trabajo');
            $table->foreignId('solicitud_id')->constrained('solicitudes');
            $table->foreignId('tienda_id')->constrained('tiendas');
            $table->foreignId('prioridad_id')->constrained('prioridades');
            $table->foreignId('tipo_traslado_id')->constrained('tipo_traslados');
            $table->foreignId('tecnico_id')->constrained('tecnicos');
            $table->string('numero_ticket');
            $table->string('imagen_solicitud_path')->nullable();
            $table->foreignId('tipolabor_id')->constrained('tipolabores');
            $table->string('estado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orden_trabajo');
    }
}
