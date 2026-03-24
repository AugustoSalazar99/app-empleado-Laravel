<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'estado',
        'cedula',
        'fecha_nacimiento',
        'email',
        'observacion',
        'fotografia',
        'fecha_ingreso',
        'cargo',
        'departamento',
        'provincia_id',
        'sueldo',
        'jornada_parcial',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'fecha_ingreso' => 'date',
        'sueldo' => 'decimal:2',
    ];
}
