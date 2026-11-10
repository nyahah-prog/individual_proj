<?php

namespace App\Policies\V1;

use App\Models\User;
use App\Permissions\V1\Abilities;

class UserPolicy
{
    /**
     * GET - List users.
     */
    public function viewAny(User $user): bool
    {
        return $user->tokenCan(Abilities::ViewUser);
    }

    /**
     * GET - View a user.
     */
    public function view(User $user, User $model): bool
    {
        return $user->tokenCan(Abilities::ViewUser);
    }

    /**
     * POST - Create a user.
     */
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateUser);
    }

    /**
     * PUT - Replace a user.
     */
    public function replace(User $user, User $model): bool
    {
        return $user->tokenCan(Abilities::ReplaceUser);
    }

    /**
     * PATCH - Update a user.
     */
    public function update(User $user, User $model): bool
    {
        return $user->tokenCan(Abilities::UpdateUser);
    }

    /**
     * DELETE - Delete a user.
     */
    public function delete(User $user, User $model): bool
    {
        return $user->tokenCan(Abilities::DeleteUser);
    }
}
