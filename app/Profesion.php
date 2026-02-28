<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Profesion extends Model
{
    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'profesiones';


    protected $fillable = [
        'slug','descripcion','azul','verde','rojo', 'amarillo', 'estado',
        'tipo','estado','usuario_registra','usuario_actualiza'
    ];
}
