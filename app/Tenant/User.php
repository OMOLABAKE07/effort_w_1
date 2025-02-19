<?php

namespace App\Tenant;


use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Support\Facades\Cookie;
use Ramsey\Uuid\Uuid;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;
    use HasRoles;
    use HasPermissions;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $primaryKey = 'id';


    protected $with = ['lgas', 'staff', 'student', 'guardian'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'user_id', 'fname', 'lname', 'mname', 'email', 'phone', 'sex', 'dob', 'image', 'address', 'lga_id',
         'password', 'google2fa_secret', 'google2fa_enable','google2fa_verified'
    ];



    /**
     * Set the user's last name.
     *
     * @param  string  $value
     * @return void
     */
    public function setLnameAttribute($value)
    {
        $this->attributes['lname'] = strtoupper($value);
    }

    /**
     * Set the user's user ID.
     *
     * @param  string  $value
     * @return void
     */
    public function setUserIdAttribute($value)
    {
        $this->attributes['user_id'] = strtoupper($value);
    }


    /**
     * Set the user's first name.
     *
     * @param  string  $value
     * @return void
     */
    public function setFnameAttribute($value)
    {
        $this->attributes['fname'] = ucfirst(strtolower($value));
    }


    /**
     * Set the user's first name.
     *
     * @param  string  $value
     * @return void
     */
    public function setMnameAttribute($value)
    {
        $this->attributes['mname'] = ucfirst(strtolower($value));
    }

    /**
     * Set the user's email.
     *
     * @param  string  $value
     * @return void
     */
    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower($value);
    }


    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    /**
     * Get the post that owns the comment.
     */
    public function lgas(): HasOne
    {
        return $this->hasOne(StateLga::class, 'id', 'lga_id');
    }


    /**
     *
     */
    public function staff()
    {
        return $this->hasOne(Staff::class);
    }


    /**
     *
     */
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function lessonNotes()
    {
        return $this->hasMany(LessonNote::class);
    }

    public function RecordedVideos()
    {
        return $this->hasMany(RecordedVideo::class);
    }

    public function forumChat()
    {
        return $this->hasMany(ForumChat::class);
    }

    public function UserRatings()
    {
        return $this->hasMany(UserRating::class);
    }

    public function UserMonitor()
    {
        return $this->hasMany(UserMonitor::class);
    }

    public function staffSubject()
    {
        return $this->hasMany(StaffSubject::class);
    }

    public function classTeacher()
    {
        return $this->hasMany(classTeacher::class);
    }

    public function quiz()
    {
        return $this->hasMany(Quiz::class, 'id', 'created_by');
    }


    /**
     *
     */
    public function guardian()
    {
        return $this->hasOne(Guardian::class);
    }

    /**
     *
     */
    public function registration()
    {
        return $this->hasOne(StudentRegistration::class)->with(['study_mode', 'curriculum', 'programme', 'class_description']);
    }

    public function sentMessage()
    {
        return $this->hasMany('App\Tenant\chatMessage', 'from', 'id');
    }

    public function receivedMessage()
    {
        return $this->hasMany('App\Tenant\chatMessage', 'to', 'id');
    }

    public function loginSecurity()
    {
        return $this->hasOne('App\LoginSecurity');
    }


    // public function can($abilities, $arguments = [])
    // {
    //     dd("i ma here");
    // }

    /**
     * Determine if the model has (one of) the given role(s).
     *
     * @param string|int|array|\Spatie\Permission\Contracts\Role|\Illuminate\Support\Collection $roles
     * @param string|null $guard
     * @return bool
     */
    public function hasRole($roles, string $guard = null): bool
    {

        $guard = 'web';
        if (is_string($roles) && false !== strpos($roles, '|')) {
            $roles = $this->convertPipeToArray($roles);
        }

        if (is_string($roles)) {
            return $guard
                ? $this->roles->where('guard_name', $guard)->contains('name', $roles)
                : $this->roles->contains('name', $roles);
        }

        if (is_int($roles)) {
            return $guard
                ? $this->roles->where('guard_name', $guard)->contains('id', $roles)
                : $this->roles->contains('id', $roles);
        }

        if ($roles instanceof Role) {
            return $this->roles->contains('id', $roles->id);
        }


        if (is_array($roles)) {
            foreach ($roles as $role) {
                if ($this->hasRole($role, $guard)) {
                    return true;
                }
            }

            return false;
        }

        return $roles->intersect($guard ? $this->roles->where('guard_name', $guard) : $this->roles)->isNotEmpty();
    }

     /**
     * Ecrypt the user's google_2fa secret.
     *
     * @param  string  $value
     * @return string
     */
    // public function setGoogle2faSecretAttribute($value)
    // {
    //      $this->attributes['google2fa_secret'] = encrypt($value);
    // }

    /**
     * Decrypt the user's google_2fa secret.
     *
     * @param  string  $value
     * @return string
     */
    // public function getGoogle2faSecretAttribute($value)
    // {
    //     // return decrypt($value);
    // }



    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($instance) {
            $instance->id = Uuid::uuid4();
        });

        static::created(function ($instance) {
            // event(new UserCreated($instance));
        });
    }
}
