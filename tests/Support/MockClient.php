<?php

declare(strict_types=1);

namespace Mono\Tests\Support;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Mono\MonoClient;
use Psr\Http\Message\RequestInterface;
use Psr\Log\LoggerInterface;

/**
 * Builds a MonoClient backed by a Guzzle MockHandler (no network).
 */
final class MockClient
{
    public MockHandler $handler;

    /** @var list<array{request: RequestInterface, options: array<string, mixed>}> */
    public array $history = [];

    public MonoClient $client;

    /**
     * @param  array{base_url?: string, timeout?: float, connect_timeout?: float, realtime?: bool, logger?: ?LoggerInterface, debug?: bool}  $options
     */
    public function __construct(string $apiKey = 'test-key-123', array $options = [])
    {
        $this->handler = new MockHandler;
        $stack = HandlerStack::create($this->handler);
        $stack->push(Middleware::history($this->history));

        $this->client = new MonoClient(
            $apiKey,
            $options + ['base_url' => 'http://mock.local'],
            new Client(['handler' => $stack]),
        );
    }

    /**
     * Queue a successful (200) envelope response.
     *
     * @param  array<string, mixed>  $data
     */
    public function enqueueOk(array $data = []): void
    {
        $this->handler->append(new Response(200, ['Content-Type' => 'application/json'], json_encode([
            'status' => 200,
            'success' => true,
            'message' => 'ok',
            'data' => $data,
        ], JSON_THROW_ON_ERROR)));
    }

    /**
     * Queue an error response.
     *
     * @param  array<string, mixed>  $body
     */
    public function enqueueError(int $status, array $body = []): void
    {
        $body += ['status' => $status, 'success' => false, 'message' => 'error'];
        $this->handler->append(new Response($status, ['Content-Type' => 'application/json'], json_encode($body, JSON_THROW_ON_ERROR)));
    }

    /**
     * @return array{request: RequestInterface, options: array<string, mixed>}|null
     */
    public function lastRequest(): ?array
    {
        return $this->history !== [] ? $this->history[count($this->history) - 1] : null;
    }

    /**
     * Decode the JSON body of the last request.
     *
     * @return array<string, mixed>
     */
    public function lastRequestBody(): array
    {
        $last = $this->lastRequest();
        if ($last === null) {
            return [];
        }
        $decoded = json_decode((string) $last['request']->getBody(), true);

        return is_array($decoded) ? $decoded : [];
    }
}
