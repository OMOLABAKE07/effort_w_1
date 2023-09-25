<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class mailMessage extends Model
{
    use SoftDeletes;
    protected $guarded = [];
}
