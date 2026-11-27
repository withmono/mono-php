<?php

declare(strict_types=1);

namespace Mono\Tests;

use Mono\Tests\Support\MockClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class MoneyOperationsTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: list<mixed>, 2: string, 3: string}>
     */
    public static function operations(): array
    {
        return [
            'createASubaccount' => ['createASubaccount', [['name' => 'Payouts']], 'POST', '/v2/payments/payout/sub-account'],
            'fetchAllSubaccounts' => ['fetchAllSubaccounts', [['limit' => '10']], 'GET', '/v2/payments/payout/sub-accounts'],
            'payouts' => ['payouts', [['limit' => '10']], 'GET', '/v2/payments/payouts'],
            'payoutTransactions' => ['payoutTransactions', ['payout-1', ['limit' => '10']], 'GET', '/v2/payments/payout/payout-1/transactions'],
            'refund' => ['refund', [['amount' => 100000]], 'POST', '/v2/payments/refund'],
        ];
    }

    /**
     * @param  list<mixed>  $args
     */
    #[DataProvider('operations')]
    public function test_operation_sends_the_expected_request(string $method, array $args, string $httpMethod, string $expectedPath): void
    {
        $mock = new MockClient;
        $mock->enqueueOk(['id' => 'test']);

        $mock->client->moneyOperations()->$method(...$args);

        $last = $mock->lastRequest();
        $this->assertNotNull($last);
        $this->assertSame($httpMethod, $last['request']->getMethod());
        $this->assertSame($expectedPath, $last['request']->getUri()->getPath());
    }

    public function test_refund_sends_the_request_body(): void
    {
        $mock = new MockClient;
        $mock->enqueueOk(['id' => 'refund-1']);

        $params = [
            'amount' => 100000,
            'payout' => 'payout-1',
            'narration' => 'Refund for order 42',
        ];
        $mock->client->moneyOperations()->refund($params);

        $this->assertSame($params, $mock->lastRequestBody());
    }
}
