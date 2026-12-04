<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Complaint;
use Illuminate\Auth\Access\HandlesAuthorization;

class ComplaintPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_complaint') || !auth()->user()->is_admin;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Complaint $complaint): bool
    {
        return $user->can('view_complaint') || !auth()->user()->is_admin;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_complaint') || !auth()->user()->is_admin;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Complaint $complaint): bool
    {
        return $user->can('update_complaint') || !auth()->user()->is_admin;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Complaint $complaint): bool
    {
        return $user->can('delete_complaint') || !auth()->user()->is_admin;
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('{{ DeleteAny }}') || !auth()->user()->is_admin;
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, Complaint $complaint): bool
    {
        return $user->can('{{ ForceDelete }}') || !auth()->user()->is_admin;
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('{{ ForceDeleteAny }}') || !auth()->user()->is_admin;
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, Complaint $complaint): bool
    {
        return $user->can('{{ Restore }}') || !auth()->user()->is_admin;
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('{{ RestoreAny }}') || !auth()->user()->is_admin;
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, Complaint $complaint): bool
    {
        return $user->can('{{ Replicate }}') || !auth()->user()->is_admin;
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('{{ Reorder }}') || !auth()->user()->is_admin;
    }
}
