<?php

declare(strict_types=1);

namespace Mono\Tests;

use Mono\Resources\Prove;
use Mono\Tests\Support\MockClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ProveTest extends TestCase
{
    /**
     * Table of every Prove operation: name, HTTP method, expected path, call.
     *
     * @return list<array{0: string, 1: string, 2: string, 3: callable(Prove): array<string, mixed>}>
     */
    private static function operationTable(): array
    {
        return [
            ['blacklistCustomer', 'POST', '/v1/prove/customers/blacklist', static fn (Prove $r) => $r->blacklistCustomer(['customer_reference' => 'CUST-123'])],
            ['fetchAllSharedCustomersDetails', 'GET', '/v1/prove/customers', static fn (Prove $r) => $r->fetchAllSharedCustomersDetails()],
            ['fetchCustomerDetails', 'GET', '/v1/prove/customers/CUST-123', static fn (Prove $r) => $r->fetchCustomerDetails('CUST-123')],
            ['initiateProve', 'POST', '/v1/prove/initiate', static fn (Prove $r) => $r->initiateProve()],
            ['revokeDataAccess', 'DELETE', '/v1/prove/customers/CUST-123', static fn (Prove $r) => $r->revokeDataAccess('CUST-123')],
            ['whitelistCustomer', 'POST', '/v1/prove/customers/whitelist', static fn (Prove $r) => $r->whitelistCustomer(['customer_reference' => 'CUST-123'])],
        ];
    }

    /**
     * @return list<array{0: string, 1: string, 2: string, 3: callable(Prove): array<string, mixed>}>
     */
    public static function operationsProvider(): array
    {
        return self::operationTable();
    }

    public function test_operation_table_covers_every_operation(): void
    {
        $this->assertCount(6, self::operationTable());
    }

    #[DataProvider('operationsProvider')]
    public function test_operation_hits_the_expected_route(string $name, string $httpMethod, string $path, callable $call): void
    {
        $mock = new MockClient;
        $mock->enqueueOk(['id' => 1]);

        $call($mock->client->prove());

        $last = $mock->lastRequest();
        $label = sprintf('%s should send %s %s', $name, $httpMethod, $path);
        $this->assertNotNull($last, $label);
        $this->assertSame($httpMethod, $last['request']->getMethod(), $label);
        $this->assertSame($path, (string) $last['request']->getUri()->getPath(), $label);
    }

    public function test_initiate_prove_sends_the_request_body(): void
    {
        $mock = new MockClient;
        $mock->enqueueOk(['status' => 'PENDING']);

        $params = [
            'customer_reference' => 'CUST-123',
            'purpose' => 'LOAN_VERIFICATION',
            'callback_url' => 'https://example.com/callbacks/prove',
        ];
        $mock->client->prove()->initiateProve($params);

        $this->assertSame($params, $mock->lastRequestBody());
    }
}
