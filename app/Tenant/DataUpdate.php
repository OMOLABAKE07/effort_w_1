<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Ramsey\Uuid\Uuid;

class DataUpdate extends Model
{
    protected $guarded=[];
    protected $with=['lga'];
    protected $casts=['initial_data' => 'array'];
    protected $keyType = 'string';

    public $incrementing = false;

    protected $primaryKey = 'id';
    public function lga():BelongsTo
    {
        return $this->belongsTo(StateLga::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($data) {
            $data->id = Uuid::uuid4();
        });
        
        
    }
}
