<?php

declare(strict_types=1);

namespace Mono\Exceptions;

use Throwable;

/**
 * Thrown when the request timed out.
 */
class TimeoutException extends NetworkException
{
    public function __construct(string $message = 'request timed out', ?Throwable $previous = null)
    {
        parent::__construct($message, $previous);
    }
}
