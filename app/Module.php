<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'id','mod_name', 'mod_links', 'mod_permissions', 'mod_status', 'mod_description'
    ];


    // public function package()
    // {
    //     return $this->belongsTo('App\Package');
    // }

    public function plans()
    {
        return $this->belongsToMany('App\Plan', 'plan_module', 'module_id', 'plan_id');
    }

    public function packages()
    {
        return $this->belongsToMany('App\Package', 'package_module', 'module_id', 'package_id');
    }

    public function modulechildren(){
        return $this->hasMany('App\ModuleChild');
    }

    public function permissions(){
        return $this->hasMany('App\Permission');
    }
}
