<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    public $timestamps = false;

    protected $table = 'cargos';

    protected $primaryKey = 'id';

    protected $fillable = [
        'slug','empresa_id','herramienta_id','nombre_cargo', 'nivel_cargo', 'area_cargo', 'cargo_supervisor', 'cargo_par', 
        'num_roles_similares','tiempo_proceso','perspectiva','evaluador_supervisor','evaluador_par','evaluador_th',
        'cuadrante_a','cuadrante_b','cuadrante_c','cuadrante_d','num_funciones',
        'pond_th','pond_supervisor','pond_par','b4L_lineal_lateralA','b4L_frontal_basalB','estado',
        'usuario_crea','usuario_actualiza','f_creación','f_actualizacion'        
    ];

}
