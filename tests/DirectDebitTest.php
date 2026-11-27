<?php

declare(strict_types=1);

namespace Mono\Tests;

use Mono\Tests\Support\MockClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DirectDebitTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: list<mixed>, 2: string, 3: string}>
     */
    public static function operations(): array
    {
        return [
            'balanceInquiry' => ['balanceInquiry', ['mandate-1'], 'GET', '/v3/payments/mandates/mandate-1/balance-inquiry'],
            'debitAccount' => ['debitAccount', ['mandate-1', ['amount' => 100000]], 'POST', '/v3/payments/mandates/mandate-1/debit'],
            'retrieveAllDebits' => ['retrieveAllDebits', [['limit' => '10']], 'GET', '/v3/payments/mandates/debits'],
            'retrieveADebit' => ['retrieveADebit', ['mandate-1', 'ref-1'], 'GET', '/v3/payments/mandates/mandate-1/debits/ref-1'],
            'fetchAllDebitsForAMandate' => ['fetchAllDebitsForAMandate', ['mandate-1', ['limit' => '10']], 'GET', '/v3/payments/mandates/mandate-1/debits'],
            'cancelAMandate' => ['cancelAMandate', ['mandate-1'], 'PATCH', '/v3/payments/mandates/mandate-1/cancel'],
            'createAMandate' => ['createAMandate', [['bank' => 21]], 'POST', '/v3/payments/mandates'],
            'getAllMandates' => ['getAllMandates', [['limit' => '10']], 'GET', '/v3/payments/mandates'],
            'getBanks' => ['getBanks', [], 'GET', '/v3/banks/list'],
            'initiateMandateAuthorisation' => ['initiateMandateAuthorisation', [['account_holder' => 'Ada Obi']], 'POST', '/v2/payments/initiate'],
            'pauseAMandate' => ['pauseAMandate', ['mandate-1'], 'PATCH', '/v3/payments/mandates/mandate-1/pause'],
            'reinstateAMandate' => ['reinstateAMandate', ['mandate-1'], 'PATCH', '/v3/payments/mandates/mandate-1/reinstate'],
            'retrieveAMandate' => ['retrieveAMandate', ['mandate-1'], 'GET', '/v3/payments/mandates/mandate-1'],
            'retrieveAMandateViaReference' => ['retrieveAMandateViaReference', ['mandate-1', 'ref-1'], 'GET', '/v3/payments/mandates/mandate-1'],
            'signedMandateApiReferenceDeprecated' => ['signedMandateApiReferenceDeprecated', [['bank' => 21]], 'POST', '/v3/payments/mandates'],
            'togglePartialSweep' => ['togglePartialSweep', ['mandate-1'], 'PATCH', '/v3/payments/mandates/mandate-1/partial-sweep/toggle'],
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

        $mock->client->directDebit()->$method(...$args);

        $last = $mock->lastRequest();
        $this->assertNotNull($last);
        $this->assertSame($httpMethod, $last['request']->getMethod());
        $this->assertSame($expectedPath, $last['request']->getUri()->getPath());

        if ($method === 'retrieveAMandateViaReference') {
            $this->assertStringContainsString('reference=ref-1', (string) $last['request']->getUri()->getQuery());
        }
    }

    public function test_create_a_mandate_sends_the_request_body(): void
    {
        $mock = new MockClient;
        $mock->enqueueOk(['id' => 'mandate-1']);

        $params = [
            'account_holder' => 'Ada Obi',
            'customer' => 'cus-1',
            'bank' => 21,
            'amount' => 100000,
        ];
        $mock->client->directDebit()->createAMandate($params);

        $this->assertSame($params, $mock->lastRequestBody());
    }

    public function test_debit_account_sends_the_request_body(): void
    {
        $mock = new MockClient;
        $mock->enqueueOk(['status' => 'pending']);

        $params = [
            'amount' => 100000,
            'narration' => 'Debit for services',
        ];
        $mock->client->directDebit()->debitAccount('mandate-1', $params);

        $this->assertSame($params, $mock->lastRequestBody());
    }
}
