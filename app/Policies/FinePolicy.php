<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Fine;

class FinePolicy
{
    public function view(User $user, Fine $fine): bool
    {
        return $user->isAdmin() || $user->isOfficer() || $user->id === $fine->borrowing->user_id;
    }

    public function payFine(User $user, Fine $fine): bool
    {
        return $user->id === $fine->borrowing->user_id;
    }

    public function admin(User $user): bool
    {
        return $user->isAdmin();
    }
}
