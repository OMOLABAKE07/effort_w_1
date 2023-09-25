<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PlacementPaymentTransaction extends Model
{
    // protected $casts=['trans_response'];
    public function users() :BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');

    }
    
}
