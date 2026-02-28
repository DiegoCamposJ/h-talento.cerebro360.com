<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Variable extends Model
{
    protected $table = 'variables';

    protected $primaryKey = 'id';

    protected $fillable = [
        'slug','herramienta_id', 'descripcion', 'descripcion2', 'descripcion3', 'usuario_registra', 'usuario_actualiza',
        'created_at','updated_at'
    ];
    
    
    public function herramienta()
    {
        return $this->belongsTo(Herramienta::class);
    }
}
