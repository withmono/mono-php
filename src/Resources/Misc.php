<?php

declare(strict_types=1);

namespace Mono\Resources;

use Mono\Http\Transport;

/**
 * Miscellaneous API operations.
 */
class Misc
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Fetch the list of supported institutions (bank coverage).
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function bankCoverage(array $query = []): array
    {
        return $this->transport->request('GET', '/v3/institutions', $query);
    }

    /**
     * Perform a bank account name enquiry.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function nameEnquiry(array $params): array
    {
        return $this->transport->request('POST', '/v1/misc/verify/account', [], $params);
    }
}
