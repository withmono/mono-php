<?php

declare(strict_types=1);

namespace Mono\Tests;

use Mono\Tests\Support\MockClient;
use PHPUnit\Framework\TestCase;

class LookupTest extends TestCase
{
    /**
     * @return list<array{0: string, 1: \Closure(MockClient): array<string, mixed>, 2: string, 3: string}>
     */
    private function operationTable(): array
    {
        return [
            // Lookup (top-level)
            ['accountNumberLookup', fn (MockClient $mock) => $mock->client->lookup()->accountNumberLookup(), 'POST', '/v3/lookup/account-number'],
            ['houseAddressVerification', fn (MockClient $mock) => $mock->client->lookup()->houseAddressVerification(), 'POST', '/v3/lookup/address'],
            ['banksListingNip', fn (MockClient $mock) => $mock->client->lookup()->banksListingNip(), 'GET', '/v3/lookup/banks'],
            ['creditHistory', fn (MockClient $mock) => $mock->client->lookup()->creditHistory('provider-x'), 'POST', '/v3/lookup/credit-history/provider-x'],
            ['driversLicenseLookup', fn (MockClient $mock) => $mock->client->lookup()->driversLicenseLookup(), 'POST', '/v3/lookup/driver_license'],
            ['internationalPassportLookup', fn (MockClient $mock) => $mock->client->lookup()->internationalPassportLookup(), 'POST', '/v3/lookup/passport'],
            ['mashupLookup', fn (MockClient $mock) => $mock->client->lookup()->mashupLookup(), 'POST', '/v3/lookup/mashup'],
            ['pollNinJob', fn (MockClient $mock) => $mock->client->lookup()->pollNinJob('job-123'), 'GET', '/v3/lookup/nin/job-123/job'],
            ['ninLookup', fn (MockClient $mock) => $mock->client->lookup()->ninLookup(), 'POST', '/v3/lookup/nin'],
            ['tinLookup', fn (MockClient $mock) => $mock->client->lookup()->tinLookup(), 'POST', '/v3/lookup/tin'],
            // Bvn
            ['fetchBvnDetails', fn (MockClient $mock) => $mock->client->lookup()->bvn()->fetchBvnDetails(), 'POST', '/v3/lookup/bvn/details'],
            ['fetchBvnDetailsLegacy', fn (MockClient $mock) => $mock->client->lookup()->bvn()->fetchBvnDetailsLegacy(), 'POST', '/v3/lookup/bvn'],
            ['initiateBvnLookup', fn (MockClient $mock) => $mock->client->lookup()->bvn()->initiateBvnLookup(), 'POST', '/v3/lookup/bvn/initiate'],
            ['verifyBvnOtp', fn (MockClient $mock) => $mock->client->lookup()->bvn()->verifyBvnOtp(), 'POST', '/v3/lookup/bvn/verify'],
            // Cac
            ['lookupABusiness', fn (MockClient $mock) => $mock->client->lookup()->cac()->lookupABusiness(), 'GET', '/v3/lookup/cac'],
            ['lookupChangeOfName', fn (MockClient $mock) => $mock->client->lookup()->cac()->lookupChangeOfName('company-1'), 'GET', '/v3/lookup/cac/company/company-1/change-of-name'],
            ['lookupTheDirectors', fn (MockClient $mock) => $mock->client->lookup()->cac()->lookupTheDirectors('company-1'), 'GET', '/v3/lookup/cac/company/company-1/directors'],
            ['lookupPreviousAddress', fn (MockClient $mock) => $mock->client->lookup()->cac()->lookupPreviousAddress('company-1'), 'GET', '/v3/lookup/cac/company/company-1/previous-address'],
            ['lookupCompanyProfile', fn (MockClient $mock) => $mock->client->lookup()->cac()->lookupCompanyProfile('RC-12345'), 'GET', '/v3/lookup/cac/profile/RC-12345'],
            ['lookupPersonsWithSignificantControl', fn (MockClient $mock) => $mock->client->lookup()->cac()->lookupPersonsWithSignificantControl('company-1'), 'GET', '/v3/lookup/cac/company/company-1/psc'],
            ['lookupASecretary', fn (MockClient $mock) => $mock->client->lookup()->cac()->lookupASecretary('company-1'), 'GET', '/v3/lookup/cac/company/company-1/secretary'],
            ['lookupShareholderDetails', fn (MockClient $mock) => $mock->client->lookup()->cac()->lookupShareholderDetails('company-1'), 'GET', '/v3/lookup/cac/company/company-1'],
            ['cacStatusReport', fn (MockClient $mock) => $mock->client->lookup()->cac()->cacStatusReport('company-1'), 'GET', '/v3/lookup/cac/company/company-1/status-report'],
            // Phone
            ['initiatePhoneNumberNinLookup', fn (MockClient $mock) => $mock->client->lookup()->phone()->initiatePhoneNumberNinLookup(), 'POST', '/v3/lookup/phone/initiate'],
            ['phoneNumberNinLookup', fn (MockClient $mock) => $mock->client->lookup()->phone()->phoneNumberNinLookup(), 'POST', '/v3/lookup/phone'],
            ['verifyPhoneNumberNinOtp', fn (MockClient $mock) => $mock->client->lookup()->phone()->verifyPhoneNumberNinOtp(), 'POST', '/v3/lookup/phone/verify'],
            // Watchlist
            ['batchScreening', fn (MockClient $mock) => $mock->client->lookup()->watchlist()->batchScreening(), 'POST', '/v3/lookup/watchlist/batch'],
            ['getAuditLog', fn (MockClient $mock) => $mock->client->lookup()->watchlist()->getAuditLog('screening-1'), 'GET', '/v3/lookup/watchlist/screening-1/audit-log'],
            ['getScreeningReport', fn (MockClient $mock) => $mock->client->lookup()->watchlist()->getScreeningReport('screening-1'), 'GET', '/v3/lookup/watchlist/screening-1/report'],
            ['getScreeningResult', fn (MockClient $mock) => $mock->client->lookup()->watchlist()->getScreeningResult('screening-1'), 'GET', '/v3/lookup/watchlist/screening-1'],
            ['startMonitoring', fn (MockClient $mock) => $mock->client->lookup()->watchlist()->startMonitoring(), 'POST', '/v3/lookup/watchlist/monitor'],
            ['stopMonitoring', fn (MockClient $mock) => $mock->client->lookup()->watchlist()->stopMonitoring('monitor-1'), 'DELETE', '/v3/lookup/watchlist/monitor/monitor-1'],
            ['submitScreening', fn (MockClient $mock) => $mock->client->lookup()->watchlist()->submitScreening(), 'POST', '/v3/lookup/watchlist'],
        ];
    }

    public function test_operation_table_has_exactly33_entries(): void
    {
        $this->assertCount(33, $this->operationTable());
    }

    public function test_all_operations_hit_expected_http_method_and_path(): void
    {
        foreach ($this->operationTable() as [$name, $invoke, $method, $path]) {
            $mock = new MockClient;
            $mock->enqueueOk(['name' => $name]);

            $invoke($mock);

            $last = $mock->lastRequest();
            $this->assertNotNull($last, $name);
            $this->assertSame($method, $last['request']->getMethod(), $name);
            $this->assertSame($path, $last['request']->getUri()->getPath(), $name);
        }
    }

    public function test_account_number_lookup_sends_request_body(): void
    {
        $mock = new MockClient;
        $mock->enqueueOk();

        $mock->client->lookup()->accountNumberLookup(['account_number' => '0123456789', 'customer_name' => 'Ada']);

        $this->assertSame(
            ['account_number' => '0123456789', 'customer_name' => 'Ada'],
            $mock->lastRequestBody(),
        );
    }

    public function test_fetch_bvn_details_sends_request_body(): void
    {
        $mock = new MockClient;
        $mock->enqueueOk();

        $mock->client->lookup()->bvn()->fetchBvnDetails(['bvn' => '22123456789']);

        $this->assertSame(['bvn' => '22123456789'], $mock->lastRequestBody());
    }

    public function test_submit_screening_sends_request_body(): void
    {
        $mock = new MockClient;
        $mock->enqueueOk();

        $mock->client->lookup()->watchlist()->submitScreening([
            'name' => 'Jane Doe',
            'date_of_birth' => '1990-01-01',
        ]);

        $this->assertSame(
            ['name' => 'Jane Doe', 'date_of_birth' => '1990-01-01'],
            $mock->lastRequestBody(),
        );
    }
}
