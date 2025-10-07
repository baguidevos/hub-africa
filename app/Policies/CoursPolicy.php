<?php

namespace App\Policies;

use App\Models\Cour;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CoursPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return true;

    }

    public function view(User $user, Cour $cours): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Cour $cours): bool
    {
        return true;
    }

    public function delete(User $user, Cour $cours): bool
    {
        return true;
    }

    public function restore(User $user, Cour $cours): bool
    {
        return true;
    }

    public function forceDelete(User $user, Cour $cours): bool
    {
        return true;
    }
}
