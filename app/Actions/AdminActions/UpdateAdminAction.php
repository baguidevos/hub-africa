<?php

namespace App\Actions\AdminActions;

use App\Models\Admin;
use App\Models\Tag;
use App\Services\AuthServices;

class UpdateAdminAction
{
    public static function execute(array $data, Admin $admin) : void
    {
       $admin->update($data);
    }
}
