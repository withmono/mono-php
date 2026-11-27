<?php

declare(strict_types=1);

namespace Mono\Tests;

use Closure;
use Mono\MonoClient;
use Mono\Tests\Support\MockClient;
use PHPUnit\Framework\TestCase;

final class CoreResourcesTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: Closure(MonoClient): array<string, mixed>, 2: string, 3: string}>
     */
    public static function operationsProvider(): array
    {
        return [
            'createACustomerBusiness' => ['createACustomerBusiness', fn (MonoClient $c) => $c->customers()->createACustomerBusiness(['name' => 'Ada']), 'POST', '/v2/customers'],
            'createACustomerIndividual' => ['createACustomerIndividual', fn (MonoClient $c) => $c->customers()->createACustomerIndividual(['name' => 'Ada']), 'POST', '/v2/customers'],
            'deleteACustomer' => ['deleteACustomer', fn (MonoClient $c) => $c->customers()->deleteACustomer('cust-1'), 'DELETE', '/v2/customers/cust-1'],
            'fetchAllLinkedAccounts' => ['fetchAllLinkedAccounts', fn (MonoClient $c) => $c->customers()->fetchAllLinkedAccounts(), 'GET', '/v2/accounts'],
            'getAllCustomerTransactions' => ['getAllCustomerTransactions', fn (MonoClient $c) => $c->customers()->getAllCustomerTransactions('cust-1'), 'GET', '/v2/customers/cust-1/transactions'],
            'listAllCustomers' => ['listAllCustomers', fn (MonoClient $c) => $c->customers()->listAllCustomers(), 'GET', '/v2/customers'],
            'retrieveACustomer' => ['retrieveACustomer', fn (MonoClient $c) => $c->customers()->retrieveACustomer('cust-1'), 'GET', '/v2/customers/cust-1'],
            'updateACustomer' => ['updateACustomer', fn (MonoClient $c) => $c->customers()->updateACustomer('cust-1', ['name' => 'New']), 'PATCH', '/v2/customers/cust-1'],
            'fetchAllPayments' => ['fetchAllPayments', fn (MonoClient $c) => $c->payments()->fetchAllPayments(), 'GET', '/v2/payments/transactions'],
            'initiateOnetimePayment' => ['initiateOnetimePayment', fn (MonoClient $c) => $c->payments()->initiateOnetimePayment(['reference' => 'ref-1', 'amount' => 100]), 'POST', '/v2/payments/initiate'],
            'verifyPaymentStatus' => ['verifyPaymentStatus', fn (MonoClient $c) => $c->payments()->verifyPaymentStatus('ref-1'), 'GET', '/v2/payments/verify/ref-1'],
            'bankCoverage' => ['bankCoverage', fn (MonoClient $c) => $c->misc()->bankCoverage(), 'GET', '/v3/institutions'],
            'nameEnquiry' => ['nameEnquiry', fn (MonoClient $c) => $c->misc()->nameEnquiry(['account_number' => '0123456789']), 'POST', '/v1/misc/verify/account'],
        ];
    }

    public function test_thirteen_core_operations_are_covered(): void
    {
        $this->assertCount(13, self::operationsProvider());
    }

    /**
     * @dataProvider operationsProvider
     */
    public function test_core_operation_route(string $name, Closure $call, string $method, string $path): void
    {
        $mock = new MockClient('key');
        $mock->enqueueOk();

        $call($mock->client);

        $request = $mock->lastRequest()['request'];
        $this->assertSame($method, $request->getMethod(), $name);
        $this->assertSame($path, $request->getUri()->getPath(), $name);
    }

    public function test_create_customer_business_request_body(): void
    {
        $mock = new MockClient('key');
        $mock->enqueueOk();

        $mock->client->customers()->createACustomerBusiness([
            'name' => 'Ada Obi',
            'email' => 'ada@example.com',
            'phone_number' => '+2348000000000',
            'business_name' => 'Obi Ltd',
        ]);

        $body = $mock->lastRequestBody();
        $this->assertSame('Ada Obi', $body['name']);
        $this->assertSame('Obi Ltd', $body['business_name']);
        $this->assertSame('ada@example.com', $body['email']);
    }

    public function test_initiate_onetime_payment_request_body(): void
    {
        $mock = new MockClient('key');
        $mock->enqueueOk();

        $mock->client->payments()->initiateOnetimePayment([
            'reference' => 'ref-1',
            'amount' => 150000,
        ]);

        $body = $mock->lastRequestBody();
        $this->assertSame('ref-1', $body['reference']);
        $this->assertSame(150000, $body['amount']);
    }

    public function test_query_params_are_sent(): void
    {
        $mock = new MockClient('key');
        $mock->enqueueOk();

        $mock->client->customers()->listAllCustomers(['status' => 'active']);

        $this->assertSame('status=active', $mock->lastRequest()['request']->getUri()->getQuery());
    }

    public function test_response_envelope_structure(): void
    {
        $mock = new MockClient('key');
        $mock->enqueueOk(['id' => 'cust-1', 'name' => 'Ada']);

        $response = $mock->client->customers()->retrieveACustomer('cust-1');

        $this->assertSame(200, $response['status']);
        $this->assertTrue($response['success']);
        $this->assertSame('ok', $response['message']);
        $this->assertSame('cust-1', $response['data']['id']);
        $this->assertSame('Ada', $response['data']['name']);
    }
}
