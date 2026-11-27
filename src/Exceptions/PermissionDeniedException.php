<?php

declare(strict_types=1);

namespace Mono\Exceptions;

/**
 * Thrown for 403 responses: the key is valid but not allowed.
 */
class PermissionDeniedException extends MonoException {}
