<?php

namespace App\Policies;

use App\Models\ContentPage;
use App\Models\User;

class ContentPagePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:ContentPage');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ContentPage $contentPage): bool
    {
        return $user->can('View:ContentPage');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('Create:ContentPage');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ContentPage $contentPage): bool
    {
        return $user->can('Update:ContentPage');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ContentPage $contentPage): bool
    {
        return $user->can('Delete:ContentPage');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('DeleteAny:ContentPage');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ContentPage $contentPage): bool
    {
        return $user->can('Restore:ContentPage');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ContentPage $contentPage): bool
    {
        return $user->can('ForceDelete:ContentPage');
    }
}
