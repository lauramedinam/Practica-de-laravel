<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class goal extends Model
{
     //Relacion Uno a Muchos (Inversa) 
    public function game(){
        return $this->belongsTo('App\Models\game');
    }
       //Relacion Uno a Muchos (Inversa) 
    public function player(){
        return $this->belongsTo('App\Models\player');
    }
}
