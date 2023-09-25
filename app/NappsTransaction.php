<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class NappsTransaction extends Model
{
    protected $table = 'napps_transaction';
    public $incrementing = false;
    protected $guarded = [];
}
