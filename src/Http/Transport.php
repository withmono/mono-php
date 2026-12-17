<?php

declare(strict_types=1);

namespace Mono\Http;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\GuzzleException;
use Mono\Exceptions\APIException;
use Mono\Exceptions\AuthenticationException;
use Mono\Exceptions\ConflictException;
use Mono\Exceptions\MonoException;
use Mono\Exceptions\NetworkException;
use Mono\Exceptions\NotFoundException;
use Mono\Exceptions\PermissionDeniedException;
use Mono\Exceptions\RateLimitException;
use Mono\Exceptions\TimeoutException;
use Mono\Exceptions\ValidationException;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * Shared HTTP transport: headers, serialization, requests, responses.
 *
 * Requests are never retried automatically.
 *
 * When a PSR-3 logger is configured, each completed request is logged at
 * `info` level (method, path, status, duration, size) and, in debug mode,
 * the raw request and response bodies are added at `debug` level. Request
 * headers are never logged; the API key travels only in the
 * `mono-sec-key` header and therefore cannot appear in any log entry.
 * Logging never alters request behavior and never throws.
 */
class Transport
{
    private ?string $lastRawResponse = null;

    public function __construct(
        private readonly ClientInterface $client,
        private readonly string $apiKey,
        private readonly string $baseURL,
        private bool $realtime = false,
        private readonly ?LoggerInterface $logger = null,
        private readonly bool $debug = false,
    ) {}

    public function setRealtime(bool $realtime): void
    {
        $this->realtime = $realtime;
    }

    public function lastRawResponse(): ?string
    {
        return $this->lastRawResponse;
    }

    /**
     * Execute a request against the Mono API.
     *
     * @param  array<string, string>  $query
     * @param  array<string, mixed>|null  $body
     * @param  array<string, string>  $extraHeaders
     * @return array<string, mixed> the decoded response envelope
     *
     * @throws MonoException
     */
    public function request(string $method, string $path, array $query = [], ?array $body = null, array $extraHeaders = []): array
    {
        $headers = [
            'mono-sec-key' => $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
        if ($this->realtime) {
            $headers['x-realtime'] = '1';
        }
        foreach ($extraHeaders as $key => $value) {
            $headers[$key] = $value;
        }

        $options = [
            'headers' => $headers,
            'http_errors' => false,
        ];
        if ($query !== []) {
            $options['query'] = $query;
        }
        if ($body !== null) {
            $options['json'] = $body;
        }

        $requestPath = $query !== [] ? $path.'?'.http_build_query($query) : $path;
        $startedAt = hrtime(true);

        try {
            $response = $this->client->request($method, $this->baseURL.$path, $options);
        } catch (ConnectException $e) {
            // Guzzle 7 reports both connection failures and timeouts as
            // ConnectException; timeouts carry the cURL "timed out" text.
            $this->logError($method, $requestPath, $e);
            if (str_contains(strtolower($e->getMessage()), 'timed out')) {
                throw new TimeoutException('request to the Mono API timed out', $e);
            }

            throw new NetworkException('could not connect to the Mono API', $e);
        } catch (GuzzleException $e) {
            $this->logError($method, $requestPath, $e);
            throw new NetworkException('request to the Mono API failed', $e);
        }

        $raw = (string) $response->getBody();
        $this->lastRawResponse = $raw;

        $this->logRequest($method, $requestPath, $response->getStatusCode(), (int) round((hrtime(true) - $startedAt) / 1000), $body, $raw);

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            $decoded = [];
        }

        $status = $response->getStatusCode();
        if ($status >= 400) {
            throw self::exceptionForStatus(
                $status,
                (string) ($decoded['message'] ?? ''),
                $decoded,
                $raw,
            );
        }

        return $decoded;
    }

    /**
     * @param  array<string, mixed>  $response
     */
    private static function exceptionForStatus(int $status, string $message, array $response, string $raw): MonoException
    {
        $message = $message !== '' ? $message : 'Mono API error (HTTP '.$status.')';

        return match (true) {
            $status === 401 => new AuthenticationException($message, $status, $response, $raw),
            $status === 403 => new PermissionDeniedException($message, $status, $response, $raw),
            $status === 404 => new NotFoundException($message, $status, $response, $raw),
            $status === 409 => new ConflictException($message, $status, $response, $raw),
            $status === 429 => new RateLimitException($message, $status, $response, $raw),
            $status === 400 || $status === 422 => new ValidationException($message, $status, $response, $raw),
            default => new APIException($message, $status, $response, $raw),
        };
    }

    /**
     * Log a completed request. Headers (and thus the API key) are never
     * logged; only method, path, status, duration and size, plus the raw
     * bodies when debug mode is on.
     *
     * @param  array<string, mixed>|null  $body
     */
    private function logRequest(string $method, string $path, int $status, int $durationMs, ?array $body, string $raw): void
    {
        $logger = $this->logger;
        if ($logger === null) {
            return;
        }

        try {
            $context = [
                'method' => $method,
                'path' => $path,
                'status' => $status,
                'duration_ms' => $durationMs,
                'bytes' => strlen($raw),
            ];
            if ($this->debug) {
                $context['request_body'] = $body !== null ? (json_encode($body) ?: '') : '';
                $context['response_body'] = $raw;
            }
            $logger->info('Mono API request', $context);
        } catch (Throwable) {
            // Logging must never break a request.
        }
    }

    /**
     * Log a transport-level failure (no response was received).
     */
    private function logError(string $method, string $path, Throwable $e): void
    {
        $logger = $this->logger;
        if ($logger === null) {
            return;
        }

        try {
            // The exception message carries the request URL (and cURL text)
            // but never request headers, so the API key cannot leak.
            $logger->error('Mono API request failed', [
                'method' => $method,
                'path' => $path,
                'message' => $e->getMessage(),
            ]);
        } catch (Throwable) {
            // Logging must never break a request.
        }
    }
}
