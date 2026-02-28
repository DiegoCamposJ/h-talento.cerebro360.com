<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Dashboard extends Model
{
    public $timestamps = false;
    protected $table = 'dashboards';
    protected $primaryKey = 'id';

    protected $fillable = [
        'slug','empresa_id','slug','descripcion','detalle', 'fecha_creacion', 'fecha_fin',
        'usuario_crea','estado','tipo',
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class,'id');
    }

}
