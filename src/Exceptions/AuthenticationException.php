<?php

declare(strict_types=1);

namespace Mono\Exceptions;

/**
 * Thrown for 401 responses: the API key is missing or invalid.
 */
class AuthenticationException extends MonoException {}
