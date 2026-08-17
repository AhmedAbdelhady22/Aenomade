<?php

namespace App\Policies;

use App\Models\Audit;
use App\Models\User;

class AuditPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin;
    }

    public function view(User $user, Audit $audit): bool
    {
        return $user->is_admin;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, Audit $audit): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user, Audit $audit): bool
    {
        return $user->is_admin;
    }
}
