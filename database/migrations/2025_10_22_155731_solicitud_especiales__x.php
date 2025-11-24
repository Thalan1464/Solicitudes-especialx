<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('solicitudes_ex_especial', function (Blueprint $table) {
            $table->id();  

            $table->char('periodo', 5); 
            $table->string('no_de_control', 10); 
            $table->char('materia', 7); 
            $table->string('plan_de_estudios');


            $table->string('calificacion_especial', 3);
            $table->char('tipo_evaluacion', 2);
            $table->datetime('fecha_especial');
            $table->char('numero_autorizacion', 15);
            $table->char('autodidacta', 1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitudes_ex_especial');
    }
};


