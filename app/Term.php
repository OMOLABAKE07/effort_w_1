<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Term extends Model
{
    protected $connection = 'mysql';

    protected $table = 'app_terms';

    protected $fillable = [
        'term_name', 'status'
    ];

    public function subscriptions()
    {
        return $this->belongsTo(Subscription::class, 'term_id');
    }

}
