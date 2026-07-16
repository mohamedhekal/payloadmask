<?php

declare(strict_types=1);

namespace Hekal\PayloadMask\Contracts;

interface MaskerInterface
{
    public function mask(mixed $value): mixed;
}
