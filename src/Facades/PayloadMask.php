<?php

declare(strict_types=1);

namespace Hekal\PayloadMask\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static mixed mask(mixed $value)
 * @method static array<string, mixed> context(array<string, mixed> $context)
 *
 * @see \Hekal\PayloadMask\PayloadMask
 */
final class PayloadMask extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Hekal\PayloadMask\PayloadMask::class;
    }
}
