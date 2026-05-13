<?php

namespace App\Policies;

use App\budget;
use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;


class BudgetPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public function update(User $user, budget $budget)
    {
        return $user->role->permissions->contains('name', 'Edit Budgets');
    }
}
