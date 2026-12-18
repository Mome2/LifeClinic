<?php

namespace App\Enums;

enum Gender: string
{
    case Male = 'male';
    case Female = 'female';

    /**
     * Get translated label
     */
    public function label(): string
    {
        return __('gender.' . $this->value);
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
