<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Event $event): bool
    {
        if ($event->status === 'PUBLISHED' || $event->status === 'COMPLETED') {
            return true;
        }

        if ($user) {
            if ($user->id === $event->organizer_id) {
                return true;
            }
            if ($user->hasAnyRole(['admin-kemahasiswaan', 'kaprodi'])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['dosen', 'admin-kemahasiswaan', 'kaprodi']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Event $event): bool
    {
        return $user->id === $event->organizer_id && $event->status === 'DRAFT';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Event $event): bool
    {
        return $user->id === $event->organizer_id && in_array($event->status, ['DRAFT', 'REJECTED']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function approve(User $user, Event $event): bool
    {
        return $user->hasAnyRole(['admin-kemahasiswaan', 'kaprodi']) && $event->status === 'SUBMITTED';
    }
}
