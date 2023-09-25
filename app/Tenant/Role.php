<?php

namespace App\Tenant;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cookie;
use Spatie\Permission\Exceptions\RoleAlreadyExists;
use Spatie\Permission\Exceptions\RoleDoesNotExist;
use Spatie\Permission\Guard;
use Spatie\Permission\Contracts\Role as RoleContract;
use Spatie\Permission\Models\Role as Sp_Role;


class Role extends Sp_Role
{


    public static function create(array $attributes = [])
    {
        $attributes['guard_name'] = $attributes['guard_name'] ?? Guard::getDefaultName(static::class);

        if (static::where('name', $attributes['name'])->where('guard_name', $attributes['guard_name'])->where('sub_school_id', $attributes['sub_school_id'])->first()) {
            throw RoleAlreadyExists::create($attributes['name'], $attributes['guard_name']);
        }

        return static::query()->create($attributes);
    }



    /**
     * Find a role by its name and guard name.
     *
     * @param string $name
     * @param string|null $guardName
     *
     * @return \Spatie\Permission\Contracts\Role|\Spatie\Permission\Models\Role
     *
     * @throws \Spatie\Permission\Exceptions\RoleDoesNotExist
     */
    public static function findByName(string $name, $guardName = null): RoleContract
    {
        $guardName = $guardName ?? Guard::getDefaultName(static::class);
        $subschid = Cookie::get('current_sub_school');

        $role = static::where('name', $name)->where('guard_name', $guardName)->where('sub_school_id', $subschid)->first();

        if (!$role) {
            throw RoleDoesNotExist::named($name);
        }

        return $role;
    }



    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        $subschid = Cookie::get('current_sub_school');
        if(is_null($subschid)) {
            $subschid = session('current_sub_school');
        }
        static::addGlobalScope('sub_school', function (Builder $builder) use ($subschid) {
            $builder->where('sub_school_id', $subschid);
        });
    }
}
