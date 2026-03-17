<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class team_game extends Model
{
      //Relacion Uno a Muchos (Inversa) 
    public function team(){
        return $this->belongsTo('App\Models\team');
    }
      //Relacion Uno a Muchos (Inversa) 
    public function game(){
        return $this->belongsTo('App\Models\game');
    }
    
}
