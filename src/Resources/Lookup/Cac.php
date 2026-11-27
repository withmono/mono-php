<?php

declare(strict_types=1);

namespace Mono\Resources\Lookup;

use Mono\Http\Transport;

class Cac
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Look up a business on CAC.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function lookupABusiness(array $query = []): array
    {
        return $this->transport->request('GET', '/v3/lookup/cac', $query);
    }

    /**
     * Look up a company change of name.
     *
     * @return array<string, mixed>
     */
    public function lookupChangeOfName(string $id): array
    {
        return $this->transport->request('GET', '/v3/lookup/cac/company/'.$id.'/change-of-name');
    }

    /**
     * Look up the directors of a company.
     *
     * @return array<string, mixed>
     */
    public function lookupTheDirectors(string $id): array
    {
        return $this->transport->request('GET', '/v3/lookup/cac/company/'.$id.'/directors');
    }

    /**
     * Look up a company's previous address.
     *
     * @return array<string, mixed>
     */
    public function lookupPreviousAddress(string $id): array
    {
        return $this->transport->request('GET', '/v3/lookup/cac/company/'.$id.'/previous-address');
    }

    /**
     * Look up a company profile by RC number.
     *
     * @return array<string, mixed>
     */
    public function lookupCompanyProfile(string $rcnumber): array
    {
        return $this->transport->request('GET', '/v3/lookup/cac/profile/'.$rcnumber);
    }

    /**
     * Look up persons with significant control of a company.
     *
     * @return array<string, mixed>
     */
    public function lookupPersonsWithSignificantControl(string $id): array
    {
        return $this->transport->request('GET', '/v3/lookup/cac/company/'.$id.'/psc');
    }

    /**
     * Look up a company secretary.
     *
     * @return array<string, mixed>
     */
    public function lookupASecretary(string $id): array
    {
        return $this->transport->request('GET', '/v3/lookup/cac/company/'.$id.'/secretary');
    }

    /**
     * Look up shareholder details for a company.
     *
     * @return array<string, mixed>
     */
    public function lookupShareholderDetails(string $id): array
    {
        return $this->transport->request('GET', '/v3/lookup/cac/company/'.$id);
    }

    /**
     * Get a CAC status report for a company.
     *
     * @return array<string, mixed>
     */
    public function cacStatusReport(string $id): array
    {
        return $this->transport->request('GET', '/v3/lookup/cac/company/'.$id.'/status-report');
    }
}
