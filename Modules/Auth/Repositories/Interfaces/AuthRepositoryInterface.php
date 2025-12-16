<?php

namespace Modules\Auth\Repositories\Interfaces;

interface AuthRepositoryInterface
{
    public function loginPost($request, $school);
}