<?php

namespace App\Enums\Order;

enum OrderStatusEnum: int
{
    case CREATED = 1;
    case SUCCESS = 2;
    case CANCEL = 3;

    public static function names(): array
    {
        return array_map('strtolower',array_column(self::cases(), 'name'));
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function combine(): array
    {
        return array_combine(self::names(), self::values());
    }

    public static function map(): array
    {
        return array_combine(self::values(), self::names());
    }
}
