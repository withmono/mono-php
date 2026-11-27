<?php

declare(strict_types=1);

namespace Mono\Tests;

use Mono\Resources\WhatsAppPayments;
use Mono\Tests\Support\MockClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class WhatsAppPaymentsTest extends TestCase
{
    /**
     * Table of every WhatsApp Payments operation: name, HTTP method, expected path, call.
     *
     * @return list<array{0: string, 1: string, 2: string, 3: callable(WhatsAppPayments): array<string, mixed>}>
     */
    private static function operationTable(): array
    {
        return [
            ['getAllBeneficiaries', 'GET', '/owo/v1/beneficiaries', static fn (WhatsAppPayments $r) => $r->getAllBeneficiaries()],
            ['getBeneficiary', 'GET', '/owo/v1/beneficiaries/123', static fn (WhatsAppPayments $r) => $r->getBeneficiary('123')],
            ['link', 'POST', '/owo/v1/beneficiaries/link', static fn (WhatsAppPayments $r) => $r->link()],
            ['unlink', 'POST', '/owo/v1/beneficiaries/unlink', static fn (WhatsAppPayments $r) => $r->unlink()],
            ['allFundRequests', 'GET', '/owo/v1/fund-requests', static fn (WhatsAppPayments $r) => $r->allFundRequests()],
            ['getFundingRequestById', 'GET', '/owo/v1/fund-requests/100', static fn (WhatsAppPayments $r) => $r->getFundingRequestById('100')],
            ['initiateOneTimeFundRequest', 'POST', '/owo/v1/fund-requests', static fn (WhatsAppPayments $r) => $r->initiateOneTimeFundRequest()],
            ['initiateRecurringFundRequest', 'POST', '/owo/v1/fund-requests', static fn (WhatsAppPayments $r) => $r->initiateRecurringFundRequest()],
            ['allFundRequestPayments', 'GET', '/owo/v1/fund-requests/100/payments', static fn (WhatsAppPayments $r) => $r->allFundRequestPayments('100')],
            ['getASpecificPaymentDetail', 'GET', '/owo/v1/fund-requests/100/payments/200', static fn (WhatsAppPayments $r) => $r->getASpecificPaymentDetail('100', '200')],
            ['checkUserStatus', 'GET', '/owo/v1/users/status', static fn (WhatsAppPayments $r) => $r->checkUserStatus()],
        ];
    }

    /**
     * @return list<array{0: string, 1: string, 2: string, 3: callable(WhatsAppPayments): array<string, mixed>}>
     */
    public static function operationsProvider(): array
    {
        return self::operationTable();
    }

    public function test_operation_table_covers_every_operation(): void
    {
        $this->assertCount(11, self::operationTable());
    }

    #[DataProvider('operationsProvider')]
    public function test_operation_hits_the_expected_route(string $name, string $httpMethod, string $path, callable $call): void
    {
        $mock = new MockClient;
        $mock->enqueueOk(['id' => 1]);

        $call($mock->client->whatsappPayments());

        $last = $mock->lastRequest();
        $label = sprintf('%s should send %s %s', $name, $httpMethod, $path);
        $this->assertNotNull($last, $label);
        $this->assertSame($httpMethod, $last['request']->getMethod(), $label);
        $this->assertSame($path, (string) $last['request']->getUri()->getPath(), $label);
    }

    public function test_initiate_recurring_fund_request_sends_the_request_body(): void
    {
        $mock = new MockClient;
        $mock->enqueueOk(['status' => 'PENDING']);

        $params = [
            'user_id' => 'user-1',
            'amount' => 10000,
            'frequency' => 'WEEKLY',
            'callback_url' => 'https://example.com/callbacks/funding',
        ];
        $mock->client->whatsappPayments()->initiateRecurringFundRequest($params);

        $this->assertSame($params, $mock->lastRequestBody());
    }
}
