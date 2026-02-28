<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PreguntaB4L extends Model
{
    protected $table = 'preguntas_b4l';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'slug','evaluacionB4L_id','variable_id','descripcion','valor', 'estado', 'color',
        'tipo','pareja','usuario_actualiza','f_respuesta'];

}
