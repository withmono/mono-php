<?php

declare(strict_types=1);

namespace Mono\Tests;

use Closure;
use Mono\MonoClient;
use Mono\Tests\Support\MockClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ConnectTest extends TestCase
{
    /**
     * Table of all 35 Connect operations.
     *
     * @return list<array{0: string, 1: Closure(MonoClient): array<string, mixed>, 2: string, 3: string}>
     */
    public static function operations(): array
    {
        return [
            // Auth (3)
            ['auth.exchangeToken', fn (MonoClient $c) => $c->connect()->auth()->exchangeToken(['bank_token' => 'bt_1']), 'POST', '/v2/accounts/auth'],
            ['auth.initiateAccountLinking', fn (MonoClient $c) => $c->connect()->auth()->initiateAccountLinking([]), 'POST', '/v2/accounts/initiate'],
            ['auth.accountReauthorisation', fn (MonoClient $c) => $c->connect()->auth()->accountReauthorisation([]), 'POST', '/v2/accounts/initiate'],
            // Accounts (8)
            ['accounts.accountBalance', fn (MonoClient $c) => $c->connect()->accounts()->accountBalance('acc_1'), 'GET', '/v2/accounts/acc_1/balance'],
            ['accounts.creditWorthiness', fn (MonoClient $c) => $c->connect()->accounts()->creditWorthiness('acc_1', []), 'POST', '/v2/accounts/acc_1/creditworthiness'],
            ['accounts.accountDetails', fn (MonoClient $c) => $c->connect()->accounts()->accountDetails('acc_1'), 'GET', '/v2/accounts/acc_1'],
            ['accounts.getCustomerAccounts', fn (MonoClient $c) => $c->connect()->accounts()->getCustomerAccounts(), 'GET', '/v2/accounts'],
            ['accounts.accountIdentity', fn (MonoClient $c) => $c->connect()->accounts()->accountIdentity('acc_1'), 'GET', '/v2/accounts/acc_1/identity'],
            ['accounts.income', fn (MonoClient $c) => $c->connect()->accounts()->income('acc_1'), 'GET', '/v2/accounts/acc_1/income'],
            ['accounts.incomeRecords', fn (MonoClient $c) => $c->connect()->accounts()->incomeRecords('acc_1'), 'GET', '/v2/accounts/acc_1/income-records'],
            ['accounts.unlink', fn (MonoClient $c) => $c->connect()->accounts()->unlink('acc_1', []), 'POST', '/v2/accounts/acc_1/unlink'],
            // Transactions (3)
            ['transactions.credits', fn (MonoClient $c) => $c->connect()->transactions()->credits('acc_1'), 'GET', '/v2/accounts/acc_1/credits'],
            ['transactions.debits', fn (MonoClient $c) => $c->connect()->transactions()->debits('acc_1'), 'GET', '/v2/accounts/acc_1/debits'],
            ['transactions.transactions', fn (MonoClient $c) => $c->connect()->transactions()->transactions('acc_1'), 'GET', '/v2/accounts/acc_1/transactions'],
            // Statements (2)
            ['statements.statements', fn (MonoClient $c) => $c->connect()->statements()->statements('acc_1'), 'GET', '/v2/accounts/acc_1/statement'],
            ['statements.pollPdfStatus', fn (MonoClient $c) => $c->connect()->statements()->pollPdfStatus('acc_1', 'job_1'), 'GET', '/v2/accounts/acc_1/statement/jobs/job_1'],
            // Enrichment (10)
            ['enrichment.enrichmentRecords', fn (MonoClient $c) => $c->connect()->enrichment()->enrichmentRecords('job_1'), 'GET', '/v2/enrichments/record/job_1'],
            ['enrichment.jobTracker', fn (MonoClient $c) => $c->connect()->enrichment()->jobTracker('job_1'), 'GET', '/v2/accounts/jobs/job_1'],
            ['enrichment.statementInsights', fn (MonoClient $c) => $c->connect()->enrichment()->statementInsights('acc_1'), 'GET', '/v2/accounts/acc_1/statement/insights'],
            ['enrichment.statementInsightsRecords', fn (MonoClient $c) => $c->connect()->enrichment()->statementInsightsRecords('job_1'), 'GET', '/v2/enrichments/job_1/statement-insights/records'],
            ['enrichment.transactionCategorisation', fn (MonoClient $c) => $c->connect()->enrichment()->transactionCategorisation('acc_1', []), 'POST', '/v2/accounts/acc_1/transactions/categorise'],
            ['enrichment.transactionCategorisationRecords', fn (MonoClient $c) => $c->connect()->enrichment()->transactionCategorisationRecords(), 'GET', '/v1/enrichments/transaction-categorisation/records'],
            ['enrichment.transactionCategorisationUpload', fn (MonoClient $c) => $c->connect()->enrichment()->transactionCategorisationUpload([]), 'POST', '/v2/enrichments/transaction-categorisation'],
            ['enrichment.transactionMetadata', fn (MonoClient $c) => $c->connect()->enrichment()->transactionMetadata('acc_1', []), 'POST', '/v2/accounts/acc_1/transactions/metadata'],
            ['enrichment.transactionMetadataRecords', fn (MonoClient $c) => $c->connect()->enrichment()->transactionMetadataRecords(), 'GET', '/v1/enrichments/transaction-metadata/records'],
            ['enrichment.transactionMetadataUpload', fn (MonoClient $c) => $c->connect()->enrichment()->transactionMetadataUpload([]), 'POST', '/v2/enrichments/transaction-metadata'],
            // Investments (3)
            ['investments.assets', fn (MonoClient $c) => $c->connect()->investments()->assets('acc_1'), 'GET', '/v2/accounts/acc_1/assets'],
            ['investments.earnings', fn (MonoClient $c) => $c->connect()->investments()->earnings('acc_1'), 'GET', '/v2/accounts/acc_1/earnings'],
            ['investments.liabilities', fn (MonoClient $c) => $c->connect()->investments()->liabilities('acc_1'), 'GET', '/v2/accounts/acc_1/liabilities'],
            // Partners (6)
            ['partners.commitSession', fn (MonoClient $c) => $c->connect()->partners()->commitSession([]), 'POST', '/v2/connect/commit'],
            ['partners.createAccountLinkingSession', fn (MonoClient $c) => $c->connect()->partners()->createAccountLinkingSession([]), 'POST', '/v2/connect/session'],
            ['partners.login', fn (MonoClient $c) => $c->connect()->partners()->login([]), 'POST', '/v2/connect/login'],
            ['partners.reauthLogin', fn (MonoClient $c) => $c->connect()->partners()->reauthLogin([]), 'POST', '/v2/connect/reauth/login'],
            ['partners.reauthSession', fn (MonoClient $c) => $c->connect()->partners()->reauthSession([]), 'POST', '/v2/connect/reauth/session'],
            ['partners.retrieveSandboxCredentials', fn (MonoClient $c) => $c->connect()->partners()->retrieveSandboxCredentials([]), 'POST', '/v2/connect/sandbox'],
        ];
    }

    public function test_operation_table_has_exactly35_entries(): void
    {
        $this->assertCount(35, self::operations());
    }

    #[DataProvider('operations')]
    public function test_operation_sends_expected_method_and_path(string $name, Closure $call, string $method, string $path): void
    {
        $mock = new MockClient;
        $mock->enqueueOk();

        $call($mock->client);

        $last = $mock->lastRequest();
        $this->assertNotNull($last, "no request was made for {$name}");
        $this->assertSame($method, $last['request']->getMethod(), "unexpected method for {$name}");
        $this->assertSame($path, $last['request']->getUri()->getPath(), "unexpected path for {$name}");
    }

    public function test_exchange_token_sends_request_body(): void
    {
        $mock = new MockClient;
        $mock->enqueueOk();

        $mock->client->connect()->auth()->exchangeToken(['bank_token' => 'bank_token_123', 'type' => 'token']);

        $body = $mock->lastRequestBody();
        $this->assertSame('bank_token_123', $body['bank_token'] ?? null);
        $this->assertSame('token', $body['type'] ?? null);
    }

    public function test_response_envelope_shape(): void
    {
        $mock = new MockClient;
        $mock->enqueueOk(['account_token' => 'at_1']);

        $result = $mock->client->connect()->auth()->exchangeToken(['bank_token' => 'bt_1']);

        $this->assertIsArray($result);
        $this->assertSame(200, $result['status']);
        $this->assertTrue($result['success']);
        $this->assertSame('ok', $result['message']);
        $this->assertArrayHasKey('data', $result);
    }
}
