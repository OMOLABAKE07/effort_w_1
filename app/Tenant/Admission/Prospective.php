<?php

namespace App\Tenant\Admission;

use App\Events\ProspectiveCreated;
use Illuminate\Database\Eloquent\Model;
use App\Tenant\Guardian;
class Prospective extends Model
{
    //
    protected $table = "adm_prospectives";
    protected $primaryKey = 'user_id';
    public $incrementing = false;

    protected $fillable = [
        'user_id','form_number',
        'admission_batch_id' , 'intending_class_id' ,
        'intending_programme_id' , 'entrance_exam_score',
        'prev_school_name' , 'prev_school_address' ,
        'form_submit' ,'accept_admission_offer',
        'admitted_class_id','admitted_class_description_id' ,'admitted_programme_id' ,
        'admission_status' ,'treated_by','date_treated',
        'sub_school_id'
    ];

    public function guardians()
    {
        return $this->belongsToMany(Guardian::class, 'guardian_wards' , 'guardian_user_id' , 'ward_user_id');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($instance) {
            event(new ProspectiveCreated($instance));
        });
    }
 
}
