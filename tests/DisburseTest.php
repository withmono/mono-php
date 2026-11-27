<?php

declare(strict_types=1);

namespace Mono\Tests;

use Mono\Tests\Support\MockClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DisburseTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: list<mixed>, 2: string, 3: string}>
     */
    public static function operations(): array
    {
        return [
            'addDistributionsToBatch' => ['addDistributionsToBatch', ['batch-1', ['distributions' => []]], 'POST', '/v3/payments/disburse/disbursements/batch-1/distributions'],
            'createInstantDisbursement' => ['createInstantDisbursement', [['amount' => 100000]], 'POST', '/v3/payments/disburse/disbursements'],
            'createScheduledDisbursement' => ['createScheduledDisbursement', [['amount' => 100000]], 'POST', '/v3/payments/disburse/disbursements'],
            'createSourceAccount' => ['createSourceAccount', [['bank_code' => 21]], 'POST', '/v3/payments/disburse/source-accounts'],
            'deleteDistributionInBatch' => ['deleteDistributionInBatch', ['batch-1', 'dist-1'], 'DELETE', '/v3/payments/disburse/disbursements/batch-1/distributions/dist-1'],
            'fetchADisbursement' => ['fetchADisbursement', ['batch-1'], 'GET', '/v3/payments/disburse/disbursements/batch-1'],
            'fetchASingleDistribution' => ['fetchASingleDistribution', ['batch-1', 'dist-1'], 'GET', '/v3/payments/disburse/disbursements/batch-1/distributions/dist-1'],
            'fetchAllDisbursements' => ['fetchAllDisbursements', [['limit' => '10']], 'GET', '/v3/payments/disburse/disbursements'],
            'fetchAllDistributionsInBatch' => ['fetchAllDistributionsInBatch', ['batch-1', ['limit' => '10']], 'GET', '/v3/payments/disburse/disbursements/batch-1/distributions'],
            'fetchAllSourceAccounts' => ['fetchAllSourceAccounts', [['limit' => '10']], 'GET', '/v3/payments/disburse/source-accounts'],
            'fetchSourceAccount' => ['fetchSourceAccount', ['acct-1'], 'GET', '/v3/payments/disburse/source-accounts/acct-1'],
            'transitionDisbursement' => ['transitionDisbursement', ['batch-1', ['status' => 'completed']], 'POST', '/v3/payments/disburse/disbursements/batch-1/transition'],
            'updateDistributionInBatch' => ['updateDistributionInBatch', ['batch-1', 'dist-1', ['amount' => 50000]], 'PATCH', '/v3/payments/disburse/disbursements/batch-1/distributions/dist-1'],
            'updateSourceAccount' => ['updateSourceAccount', ['acct-1', ['status' => 'closed']], 'PUT', '/v3/payments/disburse/source-accounts/acct-1/status'],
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

        $mock->client->disburse()->$method(...$args);

        $last = $mock->lastRequest();
        $this->assertNotNull($last);
        $this->assertSame($httpMethod, $last['request']->getMethod());
        $this->assertSame($expectedPath, $last['request']->getUri()->getPath());
    }

    public function test_create_instant_disbursement_sends_the_request_body(): void
    {
        $mock = new MockClient;
        $mock->enqueueOk(['id' => 'batch-1']);

        $params = [
            'name' => 'Payouts for October',
            'amount' => 100000,
            'distributions' => [
                ['amount' => 100000, 'account_number' => '0123456789', 'name' => 'Ada Obi'],
            ],
        ];
        $mock->client->disburse()->createInstantDisbursement($params);

        $this->assertSame($params, $mock->lastRequestBody());
    }
}
