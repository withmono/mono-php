<?php

declare(strict_types=1);

namespace Mono\Tests;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use Mono\Exceptions\NetworkException;
use Mono\Tests\Support\MockClient;
use Mono\Tests\Support\RecordingLogger;
use PHPUnit\Framework\TestCase;

final class LoggingTest extends TestCase
{
    public function test_info_log_contains_method_path_and_status(): void
    {
        $logger = new RecordingLogger;
        $mock = new MockClient('secret-key-abc', ['logger' => $logger]);
        $mock->enqueueOk(['id' => 'cust-1']);

        $mock->client->customers()->listAllCustomers(['limit' => '10']);

        $info = $logger->recordsFor('info');
        $this->assertCount(1, $info);
        $this->assertSame('Mono API request', $info[0]['message']);

        $context = $info[0]['context'];
        $this->assertSame('GET', $context['method']);
        $this->assertSame('/v2/customers?limit=10', $context['path']);
        $this->assertSame(200, $context['status']);
        $this->assertIsInt($context['duration_ms']);
        $this->assertGreaterThanOrEqual(0, $context['duration_ms']);
        $this->assertIsInt($context['bytes']);
        $this->assertGreaterThan(0, $context['bytes']);
    }

    public function test_api_key_never_appears_in_logs(): void
    {
        $key = 'top-secret-key-xyz';
        $logger = new RecordingLogger;
        $mock = new MockClient($key, ['logger' => $logger, 'debug' => true]);
        $mock->enqueueOk(['reference' => 'ref-1', 'status' => 'success']);

        $mock->client->payments()->initiateOnetimePayment([
            'reference' => 'ref-1',
            'amount' => 100,
            'customer_email' => 'ada@example.com',
        ]);

        $this->assertNotCount(0, $logger->records);
        foreach ($logger->records as $record) {
            $this->assertStringNotContainsString($key, $record['message']);
            foreach ($record['context'] as $value) {
                $this->assertStringNotContainsString($key, (string) $value);
            }
        }
    }

    public function test_debug_mode_logs_request_and_response_bodies(): void
    {
        $logger = new RecordingLogger;
        $mock = new MockClient('key', ['logger' => $logger, 'debug' => true]);
        $mock->enqueueOk(['id' => 'cust-1']);

        $mock->client->customers()->retrieveACustomer('cust-1');

        $context = $logger->recordsFor('info')[0]['context'];
        $this->assertArrayHasKey('request_body', $context);
        $this->assertArrayHasKey('response_body', $context);
        $this->assertSame('', $context['request_body']);
        $this->assertStringContainsString('"cust-1"', $context['response_body']);
    }

    public function test_debug_bodies_absent_without_debug_mode(): void
    {
        $logger = new RecordingLogger;
        $mock = new MockClient('key', ['logger' => $logger]);
        $mock->enqueueOk(['id' => 'cust-1']);

        $mock->client->customers()->retrieveACustomer('cust-1');

        $context = $logger->recordsFor('info')[0]['context'];
        $this->assertArrayNotHasKey('request_body', $context);
        $this->assertArrayNotHasKey('response_body', $context);
    }

    public function test_no_logging_without_logger(): void
    {
        $mock = new MockClient('key', ['logger' => null, 'debug' => true]);
        $mock->enqueueOk(['id' => 'cust-1']);

        $mock->client->customers()->retrieveACustomer('cust-1');

        $this->assertStringContainsString('"cust-1"', (string) $mock->client->lastRawResponse());
    }

    public function test_error_log_on_transport_failure(): void
    {
        $logger = new RecordingLogger;
        $mock = new MockClient('secret-key-abc', ['logger' => $logger]);
        $mock->handler->append(new ConnectException(
            'cURL error 6: Could not resolve host: mock.local',
            new Request('GET', 'http://mock.local/v3/customers'),
        ));

        try {
            $mock->client->customers()->listAllCustomers();
            $this->fail('expected an exception');
        } catch (NetworkException) {
            // expected
        }

        $error = $logger->recordsFor('error');
        $this->assertCount(1, $error);
        $this->assertSame('GET', $error[0]['context']['method']);
        $this->assertSame('/v2/customers', $error[0]['context']['path']);
        $this->assertStringContainsString('Could not resolve host', $error[0]['context']['message']);

        foreach ($logger->records as $record) {
            $this->assertStringNotContainsString('secret-key-abc', $record['message']);
            foreach ($record['context'] as $value) {
                $this->assertStringNotContainsString('secret-key-abc', (string) $value);
            }
        }
    }
}
