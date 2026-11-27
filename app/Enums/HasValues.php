<?php

namespace App\Enums;

/** Helpers shared by the string-backed enums. */
trait HasValues
{
    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return __($this->value);
    }
}
