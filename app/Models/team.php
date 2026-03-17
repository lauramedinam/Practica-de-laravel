<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class team extends Model
{
      public function president()
    {
       // return $this->hasOne(User::class, 'foreign_key', 'local_key');
       return $this->belongsTo('App\Models\president');
    }
      // Relacion Uno a Muchos 
    public function players(){
        return $this->hasMany('App\Models\Player');
    }
      public function team_game()
    {
       // return $this->hasOne(team::class, 'foreign_key', 'local_key');
       return $this->belongsTo('App\Models\team_game');
    }
    
}
