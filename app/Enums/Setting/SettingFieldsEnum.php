<?php

namespace App\Enums\Setting;

use App\Enums\BaseEnumInterface;
use App\Enums\BaseEnumTrait;

enum SettingFieldsEnum: string implements BaseEnumInterface
{
    use BaseEnumTrait;

    case DECIMAL_POINT   = 'decimal_point';
    case CURRENCY_SYMBOL = 'currency_symbol';

    public static function labels(): array
    {
        return [
            self::DECIMAL_POINT->value   => "Decimal Point",
            self::CURRENCY_SYMBOL->value => "Currency Symbol",
        ];
    }
}
