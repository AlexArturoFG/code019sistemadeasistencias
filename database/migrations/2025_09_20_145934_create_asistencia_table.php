<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAsistenciaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asistencia', function (Blueprint $table) {
            $table->id();

            // FK empleado
            $table->foreignId('empleado_id')->constrained('empleado')->cascadeOnDelete();

            // Tipo de evento (entrada/salida) vía tabla de tipos
            $table->foreignId('asistencia_tipo_id')->constrained('asistencia_tipo');

            // Momento exacto de la marcación
            $table->dateTime('marcado_en')->index();

            // Datos adicionales
            $table->string('codigo_barras', 255)->nullable();

            $table->text('observacion')->nullable();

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
        Schema::dropIfExists('asistencia');
    }
}
