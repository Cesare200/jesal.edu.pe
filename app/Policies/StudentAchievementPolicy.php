<?php

namespace App\Policies;

use App\Models\StudentAchievement;
use App\Models\User;

class StudentAchievementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:StudentAchievement');
    }

    public function view(User $user, StudentAchievement $studentAchievement): bool
    {
        return $user->can('View:StudentAchievement');
    }

    public function create(User $user): bool
    {
        return $user->can('Create:StudentAchievement');
    }

    public function update(User $user, StudentAchievement $studentAchievement): bool
    {
        return $user->can('Update:StudentAchievement');
    }

    public function delete(User $user, StudentAchievement $studentAchievement): bool
    {
        return $user->can('Delete:StudentAchievement');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('DeleteAny:StudentAchievement');
    }

    public function restore(User $user, StudentAchievement $studentAchievement): bool
    {
        return $user->can('Restore:StudentAchievement');
    }

    public function forceDelete(User $user, StudentAchievement $studentAchievement): bool
    {
        return $user->can('ForceDelete:StudentAchievement');
    }
}
