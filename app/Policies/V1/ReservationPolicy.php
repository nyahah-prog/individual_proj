<?php

namespace App\Policies\V1;

use App\Models\Reservation;
use App\Models\User;
use App\Permissions\V1\Abilities;

class ReservationPolicy
{
    /**
     * GET - View a reservation.
     *
     * Owner, Staff and Admin.
     */
    public function view(
        User $user,
        Reservation $reservation
    ): bool {
        return $this->isOwner($user, $reservation)
            || in_array($user->role, ['staff', 'admin'], true);
    }

    /**
     * POST - Create a reservation.
     */
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateReservation)
            || $user->tokenCan(Abilities::CreateOwnReservation);
    }

    /**
     * PUT - Replace reservation fields.
     *
     * Only tokens with the replace ability.
     */
    public function replace(
        User $user,
        Reservation $reservation
    ): bool {
        return $user->tokenCan(Abilities::ReplaceReservation);
    }

    /**
     * PATCH - Update reservation fields.
     */
    public function update(
        User $user,
        Reservation $reservation
    ): bool {
        if ($user->tokenCan(Abilities::UpdateReservation)) {
            return true;
        }

        return $user->tokenCan(Abilities::UpdateOwnReservation)
            && $this->isOwner($user, $reservation);
    }

    /**
     * DELETE - Delete a reservation.
     */
    public function delete(
        User $user,
        Reservation $reservation
    ): bool {
        if ($user->tokenCan(Abilities::DeleteReservation)) {
            return true;
        }

        return $user->tokenCan(Abilities::DeleteOwnReservation)
            && $this->isOwner($user, $reservation);
    }

    /**
     * Check if the user owns the reservation.
     */
    private function isOwner(
        User $user,
        Reservation $reservation
    ): bool {
        return (int) $user->id === (int) $reservation->user_id;
    }
}
