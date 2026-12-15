<?php

namespace App\Policies;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\User;

class ComplaintPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive()
            && (
                $user->isStudent()
                || $user->isAdmin()
            );
    }

    public function view(
        User $user,
        Complaint $complaint
    ): bool {

        if (!$user->isActive()) {
            return false;
        }

        return $user->isAdmin()
            || (
                $user->isStudent()
                && $complaint->user_id === $user->id
            );
    }

    public function create(User $user): bool
    {
        return $user->isActive()
            && $user->isStudent();
    }

    public function update(
        User $user,
        Complaint $complaint
    ): bool {

        return $user->isActive()
            && $user->isStudent()
            && $complaint->user_id === $user->id
            && $complaint->isEditable();
    }

    public function withdraw(
        User $user,
        Complaint $complaint
    ): bool {

        return $user->isActive()
            && $user->isStudent()
            && $complaint->user_id === $user->id
            && $complaint->isWithdrawable();
    }

    public function updateStatus(
        User $user,
        Complaint $complaint
    ): bool {

        return $user->isActive()
            && $user->isAdmin()
            && !$complaint->isWithdrawn()
            && !in_array(
                $complaint->status,
                [
                    ComplaintStatus::Resolved,
                    ComplaintStatus::Rejected,
                ],
                true
            );
    }

    public function respond(
        User $user,
        Complaint $complaint
    ): bool {

        return $user->isActive()
            && $user->isAdmin()
            && !$complaint->isWithdrawn();
    }

    public function delete(
        User $user,
        Complaint $complaint
    ): bool {
        return false;
    }

    public function restore(
        User $user,
        Complaint $complaint
    ): bool {
        return false;
    }

    public function forceDelete(
        User $user,
        Complaint $complaint
    ): bool {
        return false;
    }
}