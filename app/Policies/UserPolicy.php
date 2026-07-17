<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function before(User $user, string $ability)
    {
        if ($user->role === 'admin') {
            return true;
        }
        return null; 
    }

    public function updateRole(User $user, User $model)
    {

        return false;

    }
}