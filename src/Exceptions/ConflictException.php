<?php

declare(strict_types=1);

namespace Mono\Exceptions;

/**
 * Thrown for 409 responses: the request conflicts with the current state.
 */
class ConflictException extends MonoException {}
