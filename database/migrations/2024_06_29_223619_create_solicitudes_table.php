<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id('id_solicitud');
            $table->foreignId('id_tienda')->constrained('tiendas');
            $table->foreignId('id_prioridad')->constrained('prioridades');
            $table->foreignId('id_tipo_traslado')->constrained('tipo_traslados');
            $table->string('numero_ticket');
            $table->string('imagen_solicitud_path')->nullable();
            $table->foreignId('id_tipolabores')->constrained('tipolabores');
            $table->enum('estado', ['SOLICITADO', 'EN PROCESO', 'FINALIZADO', 'CERRADO'])->default('SOLICITADO');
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
        Schema::dropIfExists('solicitudes');
    }
}
