<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EvaluacionB4L extends Model
{
    protected $table = 'evaluaciones_b4l';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'slug','cargo_id','persona_id',
        'v1','v2','v3','v4','v5','v6','v7','v8',
        'estado', 'ruta', 'cliente', 'fecha_inicio', 'fecha_fin', 'evaluador'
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
