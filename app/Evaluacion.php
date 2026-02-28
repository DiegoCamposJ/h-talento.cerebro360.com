<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{
    protected $table = 'evaluaciones';
    protected $primaryKey = 'id';

    protected $fillable = [
        'slug','persona_id','herramienta_id','campana_id', 'estado', 'ruta',
        'v1','v2','v3','v4','v5','v6','v7','v8','v9','v10','v11','v12',
        'h_izquierdo','h_derecho','neocortex','limbica','flujo','colorn','colorc','codigo',
        'f1x','f1y','f2x','f2y','f3x','f3y','f4x','f4y',
        'puntaje1','puntaje2','puntaje3','puntaje4','puntaje1c','puntaje2c','puntaje3c','puntaje4c',
        'carrera_preferida','carrera_preferida2','carrera_preferida3','carrera_preferida4',
        'porcentaje_cargo','tiempo','cnt_email','f_inicio','f_fin','tipo_creacion','preguntas_creadas'

    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function preguntas()
    {
        return $this->hasMany(Pregunta::class);
    }
}
