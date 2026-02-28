<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Persona extends Authenticatable
{

    use Notifiable;
    protected $table = 'personas';

    protected $primaryKey = 'id';


    protected $fillable = [
        'id_empresa',
        'slug',
        'identificacion',
        'nombre',
        'apellido',
        'f_nacimiento',
        'sexo',
        'email',
        'password',
        'estado',
        'pass',
        'acceso_capacitacion',
        'id_departamento',
        'edad',
        'lider'
    ];




    public function evaluaciones()
    {
        return $this->hasMany(Evaluacion::class);
    }

}
