<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auth\Repositories\Interfaces\AuthRepositoryInterface;
use Modules\SuperAdmin\Models\School;
use Modules\Auth\Http\Requests\LoginRequest;
use Modules\Auth\Models\Permission;

class AuthController extends Controller
{

    public function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    public function loginGet()
    {
        return view('auth::auth.login');
    }

    public function loginPost(LoginRequest $request, ?School $school = null)
    {
        return $this->authRepository->loginPost($request, $school);
    }
}
