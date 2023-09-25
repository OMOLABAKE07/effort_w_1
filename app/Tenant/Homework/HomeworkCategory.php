<?php

namespace App\Tenant\Homework;

use Illuminate\Database\Eloquent\Model;

class HomeworkCategory extends Model
{
    protected $guarded = [];

    public function homeworks()
    {
        return $this->HasMAny(Homework::class);
    }
}
