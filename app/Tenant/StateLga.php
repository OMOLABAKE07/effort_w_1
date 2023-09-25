<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Tenant\SubSchool;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StateLga extends Model
{

    protected $guarded = [];
    protected $with = ['state'];


    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];


    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }


    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'id', 'lga_id');
    }

    public function subSchool(): BelongsTo
    {
        return $this->belongsTo(SubSchool::class, 'id', 'lga_id');
    }
    

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
