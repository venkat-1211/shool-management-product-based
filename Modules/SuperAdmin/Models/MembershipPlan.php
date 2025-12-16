<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MembershipPlan extends Model
{
    use SoftDeletes;
    public function addons()
    {
        return $this->belongsToMany(
            MembershipPlanAddon::class,
            'membership_plan_addon',
            'membership_plan_id',
            'membership_plan_addon_id'
        )->withPivot('display_order', 'is_default')
        ->orderBy('display_order');
    }
}
