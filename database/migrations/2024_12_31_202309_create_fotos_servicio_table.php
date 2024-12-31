<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFotosServicioTable extends Migration
{
    public function up()
    {
        Schema::create('fotos_servicio', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_servicio');
            $table->string('imagen');
            $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('fotos_servicio');
    }
}