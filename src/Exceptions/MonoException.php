<?php

declare(strict_types=1);

namespace Mono\Exceptions;

use RuntimeException;
use Throwable;

/**
 * Base exception for all Mono SDK failures.
 *
 * Carries the HTTP status code, the decoded Mono response and the raw
 * response body. The API key is never included in the message.
 */
abstract class MonoException extends RuntimeException
{
    private int $statusCode;

    /** @var array<string, mixed> */
    private array $response;

    private ?string $rawResponse;

    /**
     * @param  array<string, mixed>  $response
     */
    public function __construct(
        string $message = '',
        int $statusCode = 0,
        array $response = [],
        ?string $rawResponse = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);

        $this->statusCode = $statusCode;
        $this->response = $response;
        $this->rawResponse = $rawResponse;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * @return array<string, mixed>
     */
    public function getResponse(): array
    {
        return $this->response;
    }

    public function getRawResponse(): ?string
    {
        return $this->rawResponse;
    }
}
