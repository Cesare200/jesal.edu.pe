<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VirtualDeskRequest;

class VirtualDeskRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:VirtualDeskRequest');
    }

    public function view(User $user, VirtualDeskRequest $deskRequest): bool
    {
        return $user->can('View:VirtualDeskRequest');
    }

    public function update(User $user, VirtualDeskRequest $deskRequest): bool
    {
        return $user->can('Update:VirtualDeskRequest');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('DeleteAny:VirtualDeskRequest');
    }
}
