<?php

declare(strict_types=1);

namespace Hekal\PayloadMask;

use Hekal\PayloadMask\Contracts\MaskerInterface;
use Hekal\PayloadMask\Maskers\RecursiveMasker;

final class PayloadMask
{
    public function __construct(
        private readonly MaskerInterface $masker,
    ) {}

    public static function make(?MaskerInterface $masker = null): self
    {
        return new self($masker ?? RecursiveMasker::fromConfig());
    }

    public function mask(mixed $value): mixed
    {
        return $this->masker->mask($value);
    }

    /**
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    public function context(array $context): array
    {
        $masked = $this->mask($context);

        return is_array($masked) ? $masked : [];
    }
}
