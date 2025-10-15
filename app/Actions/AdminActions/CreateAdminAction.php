<?php

namespace App\Actions\AdminActions;

use App\Models\Admin;
use App\Models\Tag;
use App\Services\AuthServices;

class CreateAdminAction
{
    public static function execute(array $data) : Admin
    {
      return Admin::create($data);
    }
}
