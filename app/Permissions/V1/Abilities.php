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

    /**
     * Abilities stored in the user's JWT.
     *
     * @return list<string>
     */
    public static function getAbilities(User $user): array
    {
        if (in_array($user->role, ['staff', 'admin'], true)) {
            return [
                self::CreateReservation,
                self::UpdateReservation,
                self::ReplaceReservation,
                self::DeleteReservation,
            ];
        }

        return [
            self::CreateOwnReservation,
            self::UpdateOwnReservation,
            self::DeleteOwnReservation,
        ];
    }
}
