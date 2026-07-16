<?php

declare(strict_types=1);

namespace Hekal\PayloadMask\Logging;

use Hekal\PayloadMask\PayloadMask;
use Monolog\LogRecord;
use Monolog\Processor\ProcessorInterface;

final class RedactingProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly PayloadMask $masker,
    ) {}

    public function __invoke(LogRecord $record): LogRecord
    {
        $context = $this->masker->context($record->context);
        $extra = $this->masker->context($record->extra);

        $message = $record->message;
        $maskedMessage = $this->masker->mask($message);
        if (is_string($maskedMessage)) {
            $message = $maskedMessage;
        }

        return $record->with(message: $message, context: $context, extra: $extra);
    }
}
