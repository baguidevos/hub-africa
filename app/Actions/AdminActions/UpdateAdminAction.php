<?php

namespace App\Actions\AdminActions;

use App\Models\Admin;

class UpdateAdminAction
{
    public static function execute(array $data, Admin $admin): void
    {
        $admin->update($data);
    }
}
