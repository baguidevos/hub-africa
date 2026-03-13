<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\TestMail;

class SystemController extends Controller
{
    /**
     * Send a test email.
     */
    public function testMail()
    {
        Mail::to('davidhida108@gmail.com')->send(new TestMail());
        return 'Email envoyé';
    }

    /**
     * Seed the primary admin user.
     */
    public function seedAdmin()
    {
        Admin::firstOrCreate([
            'nom' => "HIDA",
            'prenom' => "David",
            'email' => 'admin_user@gmail.com',
            'indicatif' => '+228',
            'telephone' => "92407089",
            'is_active' => true,
            'statut_approbation' => true,
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
        ]);
        return 'Admin user created';
    }

    /**
     * Seed another admin user.
     */
    public function seedAdminUrbain()
    {
        Admin::firstOrCreate([
            'nom' => "AMOUSSOU GAFAN",
            'prenom' => "Urbain",
            'email' => 'equipecube@gmail.com',
            'indicatif' => '+228',
            'telephone' => "70767694",
            'is_active' => true,
            'statut_approbation' => true,
            'password' => Hash::make('Cube45@sae'),
            'remember_token' => Str::random(10),
        ]);
        return 'Admin user created';
    }

    /**
     * Activate maintenance mode.
     */
    public function maintenanceDown()
    {
        if (app()->isDownForMaintenance()) {
            return 'Maintenance activé';
        }
        Artisan::call('down');
        return 'Maintennace activé';
    }

    /**
     * Deactivate maintenance mode.
     */
    public function maintenanceUp()
    {
        if (app()->isDownForMaintenance()) {
            Artisan::call('up');
        }
        return 'Maintennace désactivé';
    }
}
