<?php

declare(strict_types=1);

namespace Hekal\PayloadMask;

use Hekal\PayloadMask\Contracts\MaskerInterface;
use Hekal\PayloadMask\Logging\RedactingProcessor;
use Hekal\PayloadMask\Maskers\RecursiveMasker;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Monolog\Logger as MonologLogger;

final class PayloadMaskServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/payloadmask.php', 'payloadmask');

        $this->app->singleton(MaskerInterface::class, fn () => RecursiveMasker::fromConfig());
        $this->app->singleton(PayloadMask::class, fn ($app) => new PayloadMask($app->make(MaskerInterface::class)));
        $this->app->singleton(RedactingProcessor::class, fn ($app) => new RedactingProcessor($app->make(PayloadMask::class)));
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/payloadmask.php' => config_path('payloadmask.php'),
        ], 'payloadmask-config');

        if (config('payloadmask.logging.enabled', true)) {
            $this->registerLogProcessor();
        }
    }

    private function registerLogProcessor(): void
    {
        try {
            $channel = Log::channel();
        } catch (\Throwable) {
            return;
        }

        $processor = $this->app->make(RedactingProcessor::class);

        if (method_exists($channel, 'getLogger')) {
            $monolog = $channel->getLogger();
            if ($monolog instanceof MonologLogger) {
                $monolog->pushProcessor($processor);
            }
        }
    }
}
