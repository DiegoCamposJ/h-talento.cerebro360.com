<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Universidad extends Model
{
    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'universidades';


    protected $fillable = [
        'slug','nombre','ciudad','tipo','estado','usuario_registra','usuario_actualiza'
    ];
}
