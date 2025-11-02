<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpleadoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('empleado', function (Blueprint $table) {
              $table->id();
              $table->string('nombres');
              $table->string('apepaterno');
              $table->string('apmaterno');
              $table->string('DNI', 15)->unique();
            $table->string('CodigoDeBarras')->nullable();
            $table->unsignedBigInteger('sexo_id');
            $table->boolean('activo')->default(true);
            $table->foreign('sexo_id')->references('id')->on('sexo')->onDelete('cascade');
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
        Schema::dropIfExists('empleado');
    }
}
