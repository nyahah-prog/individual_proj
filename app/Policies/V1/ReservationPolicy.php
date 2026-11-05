<?php

namespace App\Policies\V1;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    /**
     * GET - View a reservation.
     */
    public function view(
        User $user,
        Reservation $reservation
    ): bool {
        return $this->hasPermission($user, $reservation);
    }

    /**
     * PUT - Replace reservation fields.
     */
    public function replace(
        User $user,
        Reservation $reservation
    ): bool {
        return $this->hasPermission($user, $reservation);
    }

    /**
     * PATCH - Update reservation fields.
     */
    public function update(
        User $user,
        Reservation $reservation
    ): bool {
        return $this->hasPermission($user, $reservation);
    }

    /**
     * DELETE - Delete a reservation.
     */
    public function delete(
        User $user,
        Reservation $reservation
    ): bool {
        return $this->hasPermission($user, $reservation);
    }

    /**
     * Shared authorization rule:
     *
     * Owner  - Allowed
     * Staff  - Allowed
     * Admin  - Allowed
     * Other regular users - Denied
     */
    private function hasPermission(
        User $user,
        Reservation $reservation
    ): bool {

        // Owner can manage their own reservation.
        if ((int) $user->id === (int) $reservation->user_id) {
            return true;
        }

        // Staff and Admin can manage reservations.
        return in_array(
            $user->role,
            ['staff', 'admin'],
            true
        );
    }
}
