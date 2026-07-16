<?php

declare(strict_types=1);

use Hekal\PayloadMask\Maskers\RecursiveMasker;

it('redacts sensitive keys recursively', function () {
    $masker = new RecursiveMasker(
        keys: ['password', 'token'],
        replacement: '[REDACTED]',
    );

    $result = $masker->mask([
        'user' => [
            'email' => 'a@b.com',
            'password' => 'secret',
            'profile' => ['token' => 'abc123'],
        ],
    ]);

    expect($result['user']['email'])->toBe('a@b.com')
        ->and($result['user']['password'])->toBe('[REDACTED]')
        ->and($result['user']['profile']['token'])->toBe('[REDACTED]');
});

it('redacts configured dot paths', function () {
    $masker = new RecursiveMasker(
        paths: ['customer.ssn'],
        replacement: '[REDACTED]',
    );

    $result = $masker->mask([
        'customer' => ['ssn' => '123-45-6789', 'name' => 'Ada'],
    ]);

    expect($result['customer']['ssn'])->toBe('[REDACTED]')
        ->and($result['customer']['name'])->toBe('Ada');
});

it('applies regex patterns to string values', function () {
    $masker = new RecursiveMasker(
        patterns: ['/\bBearer\s+[A-Za-z0-9\-._~+\/]+=*/i'],
        replacement: '[REDACTED]',
    );

    $result = $masker->mask('Authorization: Bearer abc.def.ghi');

    expect($result)->toBe('Authorization: [REDACTED]');
});

it('loads auth and pci presets', function () {
    $masker = new RecursiveMasker(presets: ['auth', 'pci']);

    $result = $masker->mask([
        'api_key' => 'k',
        'cvv' => '123',
        'ok' => true,
    ]);

    expect($result['api_key'])->toBe('[REDACTED]')
        ->and($result['cvv'])->toBe('[REDACTED]')
        ->and($result['ok'])->toBeTrue();
});
