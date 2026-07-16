<?php

declare(strict_types=1);

use Hekal\PayloadMask\Facades\PayloadMask;

it('masks via the facade using config', function () {
    $result = PayloadMask::mask([
        'password' => 'x',
        'note' => 'hello',
    ]);

    expect($result['password'])->toBe('[REDACTED]')
        ->and($result['note'])->toBe('hello');
});

it('masks log context arrays', function () {
    $result = PayloadMask::context([
        'access_token' => 'tok',
        'order_id' => 9,
    ]);

    expect($result['access_token'])->toBe('[REDACTED]')
        ->and($result['order_id'])->toBe(9);
});
