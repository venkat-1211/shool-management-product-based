<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MembershipPlanAddon extends Model
{
    use SoftDeletes;
    public function plans()
    {
        return $this->belongsToMany(MembershipPlan::class, 'membership_plan_addon')
                    ->withPivot('display_order', 'is_default');
    }
}
