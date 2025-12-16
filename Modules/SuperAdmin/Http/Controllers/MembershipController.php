<?php

namespace Modules\SuperAdmin\Http\Controllers;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class MembershipController extends Controller
{
    public function membershipPlansGet()
    {
        return view('super-admin::membership.membership-plans');
    }
}
