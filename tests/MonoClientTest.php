<?php

declare(strict_types=1);

namespace Mono\Tests;

use InvalidArgumentException;
use Mono\Exceptions\MonoException;
use Mono\MonoClient;
use Mono\Tests\Support\MockClient;
use PHPUnit\Framework\TestCase;

final class MonoClientTest extends TestCase
{
    public function test_sends_auth_header(): void
    {
        $mock = new MockClient('secret-key-abc');
        $mock->enqueueOk();

        $mock->client->customers()->listAllCustomers();

        $request = $mock->lastRequest()['request'];
        $this->assertSame('secret-key-abc', $request->getHeaderLine('mono-sec-key'));
        $this->assertSame('application/json', $request->getHeaderLine('Content-Type'));
        $this->assertSame('application/json', $request->getHeaderLine('Accept'));
    }

    public function test_base_url_override(): void
    {
        $mock = new MockClient('key', ['base_url' => 'http://custom.local/']);
        $mock->enqueueOk();

        $mock->client->misc()->bankCoverage();

        $uri = $mock->lastRequest()['request']->getUri();
        $this->assertSame('custom.local', $uri->getHost());
        $this->assertSame('/v3/institutions', $uri->getPath());
    }

    public function test_realtime_option_sends_header(): void
    {
        $mock = new MockClient('key', ['realtime' => true]);
        $mock->enqueueOk();

        $mock->client->connect()->accounts()->accountDetails('acc-1');

        $this->assertSame('1', $mock->lastRequest()['request']->getHeaderLine('x-realtime'));
    }

    public function test_realtime_header_absent_by_default(): void
    {
        $mock = new MockClient('key');
        $mock->enqueueOk();

        $mock->client->connect()->accounts()->accountDetails('acc-1');

        $this->assertSame('', $mock->lastRequest()['request']->getHeaderLine('x-realtime'));
    }

    public function test_set_realtime_toggles_header(): void
    {
        $mock = new MockClient('key');
        $mock->enqueueOk();
        $mock->enqueueOk();

        $client = $mock->client;
        $client->customers()->listAllCustomers();
        $this->assertSame('', $mock->lastRequest()['request']->getHeaderLine('x-realtime'));

        $client->setRealtime(true);
        $client->customers()->listAllCustomers();
        $this->assertSame('1', $mock->lastRequest()['request']->getHeaderLine('x-realtime'));
    }

    public function test_empty_api_key_throws(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new MonoClient('');
    }

    public function test_whitespace_api_key_throws(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new MonoClient('   ');
    }

    public function test_last_raw_response(): void
    {
        $mock = new MockClient('key');
        $mock->enqueueOk(['id' => 'cust-1']);

        $mock->client->customers()->retrieveACustomer('cust-1');

        $raw = $mock->client->lastRawResponse();
        $this->assertIsString($raw);
        $this->assertStringContainsString('"cust-1"', $raw);
    }

    public function test_api_key_never_in_exception_message(): void
    {
        $mock = new MockClient('test-key-123');
        $mock->enqueueError(500, ['message' => 'internal failure']);

        try {
            $mock->client->payments()->initiateOnetimePayment(['reference' => 'ref-1', 'amount' => 100]);
            $this->fail('expected an exception');
        } catch (MonoException $e) {
            $this->assertStringNotContainsString('test-key-123', $e->getMessage());
        }
    }

    public function test_resource_accessors_are_stable(): void
    {
        $mock = new MockClient('key');

        $this->assertSame($mock->client->customers(), $mock->client->customers());
        $this->assertSame($mock->client->connect(), $mock->client->connect());
        $this->assertSame($mock->client->lookup(), $mock->client->lookup());
    }
}
