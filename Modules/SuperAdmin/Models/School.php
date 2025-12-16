<?php

namespace Modules\SuperAdmin\Models;

use Laratrust\Models\Team as LaratrustTeam;
use Illuminate\Database\Eloquent\SoftDeletes;

class School extends LaratrustTeam
{
    use SoftDeletes;
    public $guarded = [];
}
