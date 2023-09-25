<?php

namespace App\Tenant;

use App\Events\GuardianCreated;
use Illuminate\Database\Eloquent\Model;
use App\Tenant\Admission\Prospective;
use Spatie\Activitylog\Traits\LogsActivity;

class Guardian extends Model
{
  

    protected $table = 'guardians';

    protected $fillable = [
        'user_id', 'occupation', 'marital_status'
    ];
    

    protected $primaryKey = 'user_id';
    
    public $incrementing = false;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function myWards()
    {
        return $this->belongsToMany(Prospective::class, 'guardian_wards' , 'guardian_user_id' , 'ward_user_id');
    }

    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::created(function ($instance) {
            event(new GuardianCreated($instance));
        });
    }
}
