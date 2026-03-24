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
     Schema::create('empleados', function (Blueprint $table) {
    $table->id();

    // DATOS PERSONALES
    $table->string('nombre');
    $table->string('apellido');
    $table->string('estado')->default('Activo');
    $table->string('cedula')->unique();
    $table->date('fecha_nacimiento');
    $table->string('email')->unique();
    $table->text('observacion')->nullable();
    $table->string('fotografia')->nullable();

    // DATOS LABORALES
    $table->date('fecha_ingreso');
    $table->string('cargo');
    $table->string('departamento');
    $table->unsignedBigInteger('provincia_id')->nullable();
    $table->foreign('provincia_id')->references('id')->on('provincia');
    $table->decimal('sueldo', 10, 2);
    $table->enum('jornada_parcial', ['Si', 'No'])->default('No');

    $table->timestamps();
    
});
    }


    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
