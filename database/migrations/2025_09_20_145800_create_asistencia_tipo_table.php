<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAsistenciaTipoTable extends Migration
{
    public function up()
    {
        Schema::create('asistencia_tipo', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 30)->unique(); // entrada, salida, etc.
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('asistencia_tipo');
    }
}
