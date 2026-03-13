<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class PageController extends Controller
{
    /**
     * Display the landing page.
     */
    public function landing()
    {
        return Inertia::render('landing-page');
    }

    /**
     * Display the performances page.
     */
    public function performances()
    {
        return Inertia::render('performances');
    }

    /**
     * Display the account type selection page.
     */
    public function accountTypeSelection()
    {
        return Inertia::render('account-type-selection');
    }

    /**
     * Display the SAE login page.
     */
    public function saeLogin()
    {
        return Inertia::render('sae-login');
    }

    /**
     * Display the SAE register page.
     */
    public function saeRegister()
    {
        return Inertia::render('sae-register');
    }

    /**
     * Display the coach login page.
     */
    public function coachLogin()
    {
        return Inertia::render('coach-login');
    }

    /**
     * Display the coach register page.
     */
    public function coachRegister()
    {
        return Inertia::render('coach-register');
    }

    /**
     * Display the dashboard.
     */
    public function dashboard()
    {
        return Inertia::render('dashboard');
    }
}
