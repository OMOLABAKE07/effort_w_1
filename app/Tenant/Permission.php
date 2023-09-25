<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Exceptions\PermissionAlreadyExists;
use Spatie\Permission\Guard;
use Spatie\Permission\Models\Permission as Sp_Permission;

class Permission extends Sp_Permission
{
    public static function create(array $attributes = [])
    {
        // $attributes['guard_name'] = $attributes['guard_name'] ?? Guard::getDefaultName(static::class);
        $attributes['guard_name'] = 'web';

        $permission = static::getPermissions(['name' => $attributes['name'], 'module_id' => $attributes['module_id'],  'guard_name' => $attributes['guard_name']])->first();

        if ($permission) {
            throw PermissionAlreadyExists::create($attributes['name'], $attributes['guard_name']);
        }

        return static::query()->create($attributes);
    }
}
