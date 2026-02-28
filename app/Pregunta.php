<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pregunta extends Model
{
    protected $table = 'preguntas';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'slug','evaluacion_id','variable_id','descripcion','valor', 'estado', 'color',
        'tipo','pareja','usuario_actualiza','fecha_respuesta','f_respuesta'

    ];



    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class);
    }
}
