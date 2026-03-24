<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('provincia', function (Blueprint $table) {
            $table->id();

            $table->string('nombre_provincia');
            $table->string('capital_provincia')->nullable();
            $table->text('descripcion_provincia')->nullable();
            $table->string('poblacion_provincia')->nullable();
            $table->string('superficie_provincia')->nullable();
            $table->string('latitud_provincia')->nullable();
            $table->string('longitud_provincia')->nullable();
            $table->integer('id_region')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provincia');
    }
};
