<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BackupSubscriptionTransactions extends Model
{
    protected $connection = 'mysql_backup';
    protected $table = 'subscription_transactions';

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(BackupSubscription::class);
    }
}
