<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class game extends Model
{
        public function team_game()
    {
       // return $this->hasOne(User::class, 'foreign_key', 'local_key');
       return $this->hasMany('App\Models\team_game');
    }
        public function goals()
    {
       // return $this->hasOne(User::class, 'foreign_key', 'local_key');
       return $this->hasMany('App\Models\goal');
    }
}
