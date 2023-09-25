<?php

namespace App\Tenant\Vendor;

use Illuminate\Database\Eloquent\Model;
use Ramsey\Uuid\Uuid;

class Vendor extends Model
{
    public $incrementing = false;

    protected $guarded = [];


    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($instance) {
            $instance->id = Uuid::uuid4();
        });

        static::created(function ($instance) {
            // event(new UserCreated($instance));
        });
    }
}
