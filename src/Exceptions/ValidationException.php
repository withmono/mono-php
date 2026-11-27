<?php

declare(strict_types=1);

namespace Mono\Exceptions;

/**
 * Thrown for 400/422 responses: the request was invalid.
 */
class ValidationException extends MonoException {}
