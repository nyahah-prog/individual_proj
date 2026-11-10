<?php

namespace App\Permissions\V1;

use App\Models\User;

final class Abilities
{
    // Manage any reservation (Staff and Admin).
    public const CreateReservation = 'reservation:create';

    public const UpdateReservation = 'reservation:update';

    public const ReplaceReservation = 'reservation:replace';

    public const DeleteReservation = 'reservation:delete';

    // Manage only your own reservations (regular users).
    public const CreateOwnReservation = 'reservation:own:create';

    public const UpdateOwnReservation = 'reservation:own:update';

    public const DeleteOwnReservation = 'reservation:own:delete';

    // Manage users (Admin only).
    public const ViewUser = 'user:view';

    public const CreateUser = 'user:create';

    public const UpdateUser = 'user:update';

    public const ReplaceUser = 'user:replace';

    public const DeleteUser = 'user:delete';

    /**
     * Abilities stored in the user's JWT.
     *
     * @return list<string>
     */
    public static function getAbilities(User $user): array
    {
        $reservationAbilities = [
            self::CreateReservation,
            self::UpdateReservation,
            self::ReplaceReservation,
            self::DeleteReservation,
        ];

        if ($user->role === 'admin') {
            return [
                ...$reservationAbilities,
                self::ViewUser,
                self::CreateUser,
                self::UpdateUser,
                self::ReplaceUser,
                self::DeleteUser,
            ];
        }

        if ($user->role === 'staff') {
            return $reservationAbilities;
        }

        return [
            self::CreateOwnReservation,
            self::UpdateOwnReservation,
            self::DeleteOwnReservation,
        ];
    }
}
