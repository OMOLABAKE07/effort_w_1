<?php

namespace App\Tenant\Bursary;

use Illuminate\Database\Eloquent\Model;

class BursarySettings extends Model
{
    protected $table = 'bursary_settings';
    protected $fillable = ['name','code','status','description','value','sub_school_id', 'options'];
}
