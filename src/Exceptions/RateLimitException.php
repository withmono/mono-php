<?php

declare(strict_types=1);

namespace Mono\Exceptions;

/**
 * Thrown for 429 responses: the request was rate limited.
 */
class RateLimitException extends MonoException {}
