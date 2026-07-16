<?php

declare(strict_types=1);

namespace Hekal\PayloadMask\Presets;

final class PciPreset
{
    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return [
            'card_number',
            'cardnumber',
            'pan',
            'cvv',
            'cvc',
            'cid',
            'pin',
            'track1',
            'track2',
        ];
    }

    /**
     * @return list<string>
     */
    public static function patterns(): array
    {
        return [
            // Coarse primary account number detector (13–19 digits with optional separators)
            '/\b(?:\d[ -]*?){13,19}\b/',
        ];
    }
}
