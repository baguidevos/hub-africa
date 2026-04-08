<?php

namespace App\Actions\AdminActions;

use App\Models\Admin;

class CreateAdminAction
{
    public static function execute(array $data): Admin
    {
        return Admin::create($data);
    }
}
