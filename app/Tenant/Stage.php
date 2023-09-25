<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    protected $table = 'stages';

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $fillable = [
        'id', 'sub_school_id', 'stage1', 'stage2', 'stage3', 'stage4', 'stage5', 'stage6', 'stage7'
    ];

    public function subschool()
    {
        return $this->belongsTo(SubSchool::class);
    }
    
}
