<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class AuthServices
{
    public static function AuthUser()
    {
        return Auth::user()->load('sae');
    }

    public static function AuthAdmin()
    {
        return Auth::guard('admin')->user();
    }

    public static function AuthUserSae()
    {
        return Auth::user()->sae;
    }

    public static function AuthEntrepreneur()
    {
        return Auth::guard('entrepreneur')->user()->load('sae');
    }

    public static function AuthEntrepreneurSae()
    {
        return Auth::user()->sae;
    }
}
