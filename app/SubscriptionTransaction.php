<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;

class SubscriptionTransaction extends Model
{

    protected $connection = 'mysql';
    protected $table = 'subscription_transactions';
    protected $primaryKey = 'trans_id';
    public $incrementing = false;

    protected $fillable = [
        'trans_id', 'subscription_id','amount','trans_status','trans_date','trans_response','level1_commission' , 
        'level2_commission' , 'level3_commission', 'trans_bulk_id'
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }
}
