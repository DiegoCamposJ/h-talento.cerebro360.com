<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PersonasCargas extends Model
{
    protected $table = 'personas_cargas';

    protected $primaryKey = 'id';


    protected $fillable = [
        'id_empresa','id_campana','identificacion','nombre', 'apellido',  'sexo', 'email'
    ];
}
