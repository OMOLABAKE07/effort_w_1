<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $connection = 'mysql';


    protected $fillable = [
        'id', 'pac_name', 'pac_icon', 'pac_description', 'pac_status',
    ];

    // public function modules()
    // {
    //     return $this->hasMany('App\Module');
    // }

    public function modules()
    {
        return $this->belongsToMany('App\Module', 'package_module', 'package_id', 'module_id');
    }
}
