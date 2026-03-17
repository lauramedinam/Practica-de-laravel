<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class president extends Model
{
    
    //  Relacion Uno A Uno
    public function team(){
        return $this->hasOne('App\Models\team'); 
    }

    }

