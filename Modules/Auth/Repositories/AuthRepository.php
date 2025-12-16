<?php

namespace Modules\Auth\Repositories;


use Modules\Auth\Repositories\Interfaces\AuthRepositoryInterface;
use Modules\Common\Data\GenericFormData;
// use Modules\SuperAdmin\Models\Company;
use Modules\Auth\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthRepository implements AuthRepositoryInterface
{
    public function loginPost($request, $school)
    {
        $data = GenericFormData::fromRequest($request, [
            'email', 'username', 'phone',
            'username_or_email', 'username_or_phone', 'email_or_phone',
            'password'
        ]);

        $password = $data->get('password');
        $remember = $request->filled('remember');

        // 🔒 Superadmin login
        if (is_null($school)) {
            $email = $data->get('email');
            $user = User::whereNull('school_id')->where('email', $email)->first();

            if (!$user || !Hash::check($password, $user->password)) {
                return back()->with('error', 'Invalid superadmin credentials.');
            }

            Auth::login($user, $remember);
            return redirect()->route('super-admin-dashboard')->with('success', 'Superadmin login successful!');
        }

        // ✅ school login
        if (!$school) {
            return back()->with('error', 'School not found.');
        }

        session(['current_company_id' => $school->id]);

        // 🔍 Find user by method
        $user = $this->findUserByLoginMethod($school->login_method, $data, $school->id);

        if (!$user || !Hash::check($password, $user->password)) {
            return back()->with('error', 'Invalid credentials.');
        }

        Auth::login($user, $remember);
        return redirect()->route('company.dashboard', $company->account_url)->with('success', 'School login successful!');
    }
}