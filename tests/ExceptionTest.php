<?php

declare(strict_types=1);

namespace Mono\Tests;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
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
use Mono\Tests\Support\MockClient;
use PHPUnit\Framework\TestCase;

final class ExceptionTest extends TestCase
{
    /**
     * @return array<int, array{0: int, 1: class-string}>
     */
    public static function statusProvider(): array
    {
        return [
            '400' => [400, ValidationException::class],
            '401' => [401, AuthenticationException::class],
            '403' => [403, PermissionDeniedException::class],
            '404' => [404, NotFoundException::class],
            '409' => [409, ConflictException::class],
            '422' => [422, ValidationException::class],
            '429' => [429, RateLimitException::class],
            '500' => [500, APIException::class],
        ];
    }

    /**
     * @dataProvider statusProvider
     */
    public function test_status_maps_to_exception(int $status, string $class): void
    {
        $mock = new MockClient('key');
        $mock->enqueueError($status, ['message' => 'boom', 'data' => ['detail' => 'x']]);

        try {
            $mock->client->customers()->retrieveACustomer('cust-1');
            $this->fail('expected an exception');
        } catch (MonoException $e) {
            $this->assertInstanceOf($class, $e);
            $this->assertSame($status, $e->getStatusCode());
            $this->assertSame('boom', $e->getMessage());
            $this->assertSame(['detail' => 'x'], $e->getResponse()['data']);
            $this->assertNotEmpty($e->getRawResponse());
        }
    }

    public function test_non_json_error_body_is_defensive(): void
    {
        $mock = new MockClient('key');
        $mock->handler->append(new Response(502, ['Content-Type' => 'text/plain'], 'upstream oops'));

        try {
            $mock->client->customers()->listAllCustomers();
            $this->fail('expected an exception');
        } catch (APIException $e) {
            $this->assertSame(502, $e->getStatusCode());
            $this->assertSame('upstream oops', $e->getRawResponse());
        }
    }

    public function test_error_without_message_uses_fallback(): void
    {
        $mock = new MockClient('key');
        $mock->handler->append(new Response(503, ['Content-Type' => 'application/json'], json_encode(['status' => 503, 'success' => false])));

        try {
            $mock->client->customers()->listAllCustomers();
            $this->fail('expected an exception');
        } catch (APIException $e) {
            $this->assertSame('Mono API error (HTTP 503)', $e->getMessage());
        }
    }

    public function test_connect_failure_is_network_exception(): void
    {
        $mock = new MockClient('key');
        $mock->handler->append(new ConnectException(
            'could not connect',
            new Request('GET', 'http://mock.local/v2/customers'),
        ));

        $this->expectException(NetworkException::class);

        $mock->client->customers()->listAllCustomers();
    }

    public function test_timeout_is_timeout_exception(): void
    {
        $mock = new MockClient('key');
        // Guzzle 7 reports cURL timeouts (error 28) as ConnectException.
        $mock->handler->append(new ConnectException(
            'cURL error 28: Operation timed out after 30001 milliseconds',
            new Request('GET', 'http://mock.local/v2/customers'),
        ));

        $this->expectException(TimeoutException::class);

        $mock->client->customers()->listAllCustomers();
    }

    public function test_no_retries_on_failure(): void
    {
        $mock = new MockClient('key');
        $mock->enqueueError(422, ['message' => 'invalid']);

        try {
            $mock->client->payments()->initiateOnetimePayment(['reference' => 'ref-1', 'amount' => 100]);
            $this->fail('expected an exception');
        } catch (ValidationException) {
        }

        $this->assertCount(1, $mock->history, 'the request must not be retried');
    }
}
