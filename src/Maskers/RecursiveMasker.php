<?php

declare(strict_types=1);

namespace Hekal\PayloadMask\Maskers;

use Hekal\PayloadMask\Contracts\MaskerInterface;
use Hekal\PayloadMask\Presets\AuthPreset;
use Hekal\PayloadMask\Presets\PciPreset;
use Stringable;

final class RecursiveMasker implements MaskerInterface
{
    /** @var list<string> */
    private array $keys;

    /** @var list<string> */
    private array $paths;

    /** @var list<string> */
    private array $patterns;

    /**
     * @param  list<string>  $keys
     * @param  list<string>  $paths
     * @param  list<string>  $patterns
     * @param  list<string>  $presets
     */
    public function __construct(
        array $keys = [],
        array $paths = [],
        array $patterns = [],
        array $presets = [],
        private readonly string $replacement = '[REDACTED]',
        private readonly int $maxDepth = 32,
    ) {
        foreach ($presets as $preset) {
            [$presetKeys, $presetPatterns] = $this->resolvePreset((string) $preset);
            $keys = array_merge($keys, $presetKeys);
            $patterns = array_merge($patterns, $presetPatterns);
        }

        $this->keys = array_values(array_unique(array_map(
            static fn (string $key): string => strtolower($key),
            $keys,
        )));
        $this->paths = array_values(array_unique($paths));
        $this->patterns = array_values(array_unique($patterns));
    }

    public static function fromConfig(): self
    {
        return new self(
            keys: (array) config('payloadmask.keys', []),
            paths: (array) config('payloadmask.paths', []),
            patterns: (array) config('payloadmask.patterns', []),
            presets: (array) config('payloadmask.presets', []),
            replacement: (string) config('payloadmask.replacement', '[REDACTED]'),
            maxDepth: (int) config('payloadmask.max_depth', 32),
        );
    }

    public function mask(mixed $value): mixed
    {
        return $this->walk($value, '', 0);
    }

    private function walk(mixed $value, string $path, int $depth): mixed
    {
        if ($depth > $this->maxDepth) {
            return $this->replacement;
        }

        if (is_array($value)) {
            $result = [];
            foreach ($value as $key => $item) {
                $keyString = (string) $key;
                $childPath = $path === '' ? $keyString : $path.'.'.$keyString;

                if ($this->shouldRedactKey($keyString) || $this->shouldRedactPath($childPath)) {
                    $result[$key] = $this->replacement;

                    continue;
                }

                $result[$key] = $this->walk($item, $childPath, $depth + 1);
            }

            return $result;
        }

        if (is_object($value) && ! $value instanceof Stringable) {
            $array = get_object_vars($value);
            $masked = $this->walk($array, $path, $depth);

            return is_array($masked) ? (object) $masked : $masked;
        }

        if (is_string($value) || $value instanceof Stringable) {
            return $this->maskString((string) $value);
        }

        return $value;
    }

    private function maskString(string $value): string
    {
        $masked = $value;

        foreach ($this->patterns as $pattern) {
            $masked = (string) preg_replace($pattern, $this->replacement, $masked);
        }

        return $masked;
    }

    private function shouldRedactKey(string $key): bool
    {
        return in_array(strtolower($key), $this->keys, true);
    }

    private function shouldRedactPath(string $path): bool
    {
        foreach ($this->paths as $configured) {
            if (strcasecmp($configured, $path) === 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{0: list<string>, 1: list<string>}
     */
    private function resolvePreset(string $preset): array
    {
        return match (strtolower($preset)) {
            'auth' => [AuthPreset::keys(), AuthPreset::patterns()],
            'pci' => [PciPreset::keys(), PciPreset::patterns()],
            default => [[], []],
        };
    }
}
