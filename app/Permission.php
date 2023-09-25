<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'id','name', 'description', 'module_id', 'roles'
    ];

    public function module()
    {
        return $this->belongsTo('App\Module');
    }

}
