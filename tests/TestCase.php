<?php

declare(strict_types=1);

namespace Hekal\PayloadMask\Tests;

use Hekal\PayloadMask\PayloadMaskServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [PayloadMaskServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('payloadmask.logging.enabled', false);
        $app['config']->set('payloadmask.presets', ['auth', 'pci']);
        $app['config']->set('payloadmask.replacement', '[REDACTED]');
    }
}
