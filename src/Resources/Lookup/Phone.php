<?php

declare(strict_types=1);

namespace Mono\Resources\Lookup;

use Mono\Http\Transport;

class Phone
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Initiate a phone number NIN lookup.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function initiatePhoneNumberNinLookup(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/phone/initiate', [], $params);
    }

    /**
     * Look up a NIN by phone number.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function phoneNumberNinLookup(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/phone', [], $params);
    }

    /**
     * Verify a phone number NIN OTP.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function verifyPhoneNumberNinOtp(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/phone/verify', [], $params);
    }
}
