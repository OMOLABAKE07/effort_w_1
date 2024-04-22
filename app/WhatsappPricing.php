<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappPricing extends Model
{
    use HasFactory;
    protected $connection = 'mysql';

    protected $table = 'whatsapp_pricings';

    protected $guarded = [];
}
