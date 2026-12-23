<?php

namespace App\Enums;

enum UserPosition: string
{
    case SUPER_ADMIN = 'super_admin';
    case OWNER = 'owner';
    case DOCTOR = 'doctor';
    case STAFF = 'staff';
    case Receptionist = 'receptionist';
    case Accountant = 'accountant';

    /**
     * Get translated label
     */
    public function label(): string
    {
        return __('position.' . $this->value);
    }

    /**
     * Get all values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get options for dropdown
     */
    public static function options(): array
    {
        return array_combine(
            self::values(),
            array_map(
                fn($case) => $case->label(),
                self::cases()
            )
        );
    }
}
