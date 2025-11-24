<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudEspecial extends Model
{
    use HasFactory;

    protected $table = 'solicitudes_ex_especial';

    protected $fillable = [
        'periodo',
        'no_de_control',
        'materia',
        'plan_de_estudios',
        'calificacion_especial',
        'tipo_evaluacion',
        'fecha_especial',
        'numero_autorizacion',
        'autodidacta',
    ];

    protected $casts = [
        'fecha_especial' => 'datetime',
    ];
}

