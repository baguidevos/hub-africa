<?php

namespace App\Policies;

use App\Models\RessourceCour;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RessourceCourPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, RessourceCour $ressourceCour): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, RessourceCour $ressourceCour): bool
    {
        return true;
    }

    public function delete(User $user, RessourceCour $ressourceCour): bool
    {
        return true;
    }

    public function restore(User $user, RessourceCour $ressourceCour): bool
    {
        return true;
    }

    public function forceDelete(User $user, RessourceCour $ressourceCour): bool
    {
        return true;
    }
}
