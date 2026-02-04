<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Borrowing;

class BorrowingPolicy
{
    public function approve(User $user, Borrowing $borrowing): bool
    {
        return $user->isAdmin() || $user->isOfficer();
    }

    public function confirmBorrow(User $user, Borrowing $borrowing): bool
    {
        return $user->isAdmin() || $user->isOfficer();
    }

    public function return(User $user, Borrowing $borrowing): bool
    {
        return $user->isAdmin() || $user->isOfficer();
    }

    public function reject(User $user, Borrowing $borrowing): bool
    {
        return $user->isAdmin() || $user->isOfficer();
    }

    public function view(User $user, Borrowing $borrowing): bool
    {
        return $user->isAdmin() || $user->isOfficer() || $user->id === $borrowing->user_id;
    }

    public function update(User $user, Borrowing $borrowing): bool
    {
        return $borrowing->status === 'pending' && $user->id === $borrowing->user_id;
    }

    public function delete(User $user, Borrowing $borrowing): bool
    {
        return $borrowing->status === 'pending' && $user->id === $borrowing->user_id;
    }
}
