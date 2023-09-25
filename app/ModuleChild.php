<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ModuleChild extends Model
{
    
    public function module()
    {
        return $this->belongsTo('App\Module');
    }

}
