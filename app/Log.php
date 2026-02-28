<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $table = 'logs';

    protected $primaryKey = 'id';

    protected $fillable = [
        'tipo','descripcion', 'usuario_crea', 'ip','id_empresa'
    ];
}
