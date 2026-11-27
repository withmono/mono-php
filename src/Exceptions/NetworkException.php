<?php

declare(strict_types=1);

namespace Mono\Exceptions;

use Throwable;

/**
 * Thrown when the request could not be completed (transport failure).
 */
class NetworkException extends MonoException
{
    public function __construct(string $message = 'network error', ?Throwable $previous = null)
    {
        parent::__construct($message, 0, [], null, $previous);
    }
}
