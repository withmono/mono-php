<?php

declare(strict_types=1);

namespace Mono\Resources;

use Mono\Http\Transport;
use Mono\Resources\Lookup\Bvn;
use Mono\Resources\Lookup\Cac;
use Mono\Resources\Lookup\Phone;
use Mono\Resources\Lookup\Watchlist;

class Lookup
{
    public function __construct(private readonly Transport $transport) {}

    public function bvn(): Bvn
    {
        return new Bvn($this->transport);
    }

    public function cac(): Cac
    {
        return new Cac($this->transport);
    }

    public function phone(): Phone
    {
        return new Phone($this->transport);
    }

    public function watchlist(): Watchlist
    {
        return new Watchlist($this->transport);
    }

    /**
     * Look up an account number.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function accountNumberLookup(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/account-number', [], $params);
    }

    /**
     * Verify a house address.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function houseAddressVerification(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/address', [], $params);
    }

    /**
     * List banks (NIP).
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function banksListingNip(array $query = []): array
    {
        return $this->transport->request('GET', '/v3/lookup/banks', $query);
    }

    /**
     * Fetch a credit history report.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function creditHistory(string $provider, array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/credit-history/'.$provider, [], $params);
    }

    /**
     * Look up a driver's license.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function driversLicenseLookup(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/driver_license', [], $params);
    }

    /**
     * Look up an international passport.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function internationalPassportLookup(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/passport', [], $params);
    }

    /**
     * Run a mashup lookup.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function mashupLookup(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/mashup', [], $params);
    }

    /**
     * Poll a NIN lookup job.
     *
     * @return array<string, mixed>
     */
    public function pollNinJob(string $jobId): array
    {
        return $this->transport->request('GET', '/v3/lookup/nin/'.$jobId.'/job');
    }

    /**
     * Look up a NIN.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function ninLookup(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/nin', [], $params);
    }

    /**
     * Look up a TIN.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function tinLookup(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/tin', [], $params);
    }
}
