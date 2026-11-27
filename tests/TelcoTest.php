<?php

declare(strict_types=1);

namespace Mono\Tests;

use Mono\Resources\Telco;
use Mono\Tests\Support\MockClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TelcoTest extends TestCase
{
    /**
     * Table of every Telco operation: name, HTTP method, expected path, call.
     *
     * @return list<array{0: string, 1: string, 2: string, 3: callable(Telco): array<string, mixed>}>
     */
    private static function operationTable(): array
    {
        return [
            ['telcoBalances', 'GET', '/v2/accounts/55/balances', static fn (Telco $r) => $r->telcoBalances('55')],
            ['telcoDetails', 'GET', '/v2/accounts/55', static fn (Telco $r) => $r->telcoDetails('55')],
            ['telcoIdentity', 'GET', '/v2/accounts/55/identity', static fn (Telco $r) => $r->telcoIdentity('55')],
            ['telcoLogin', 'POST', '/v2/telecom/auth', static fn (Telco $r) => $r->telcoLogin()],
            ['telcoOtpVerification', 'POST', '/v2/telecom/verify', static fn (Telco $r) => $r->telcoOtpVerification()],
            ['telcoTokenExchange', 'POST', '/v2/accounts/auth', static fn (Telco $r) => $r->telcoTokenExchange()],
            ['telcoTransactions', 'GET', '/v2/accounts/55/transactions', static fn (Telco $r) => $r->telcoTransactions('55')],
        ];
    }

    /**
     * @return list<array{0: string, 1: string, 2: string, 3: callable(Telco): array<string, mixed>}>
     */
    public static function operationsProvider(): array
    {
        return self::operationTable();
    }

    public function test_operation_table_covers_every_operation(): void
    {
        $this->assertCount(7, self::operationTable());
    }

    #[DataProvider('operationsProvider')]
    public function test_operation_hits_the_expected_route(string $name, string $httpMethod, string $path, callable $call): void
    {
        $mock = new MockClient;
        $mock->enqueueOk(['id' => 1]);

        $call($mock->client->telco());

        $last = $mock->lastRequest();
        $label = sprintf('%s should send %s %s', $name, $httpMethod, $path);
        $this->assertNotNull($last, $label);
        $this->assertSame($httpMethod, $last['request']->getMethod(), $label);
        $this->assertSame($path, (string) $last['request']->getUri()->getPath(), $label);
    }

    public function test_telco_otp_verification_sends_the_request_body(): void
    {
        $mock = new MockClient;
        $mock->enqueueOk(['status' => 'VERIFIED']);

        $params = [
            'otp' => '123456',
            'account_id' => '55',
            'purpose' => 'TOPUP',
        ];
        $mock->client->telco()->telcoOtpVerification($params);

        $this->assertSame($params, $mock->lastRequestBody());
    }
}
