<?php

declare(strict_types=1);

namespace Mono\Resources\Lookup;

use Mono\Http\Transport;

class Bvn
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Fetch BVN details.
     *
     * If `session_id` is passed in `$params`, it is stripped from the body and
     * sent as the `x-session-id` header unless `$sessionId` is supplied.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function fetchBvnDetails(array $params = [], ?string $sessionId = null): array
    {
        $headers = $this->extractSessionHeader($params, $sessionId);

        return $this->transport->request('POST', '/v3/lookup/bvn/details', [], $params, $headers);
    }

    /**
     * Fetch BVN details (legacy route; the API mapping lists both /v3/lookup/bvn and /v3/lookup/bvn/details under the same "Fetch BVN Details" operation — this is the legacy variant).
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function fetchBvnDetailsLegacy(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/bvn', [], $params);
    }

    /**
     * Initiate a BVN lookup.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function initiateBvnLookup(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/bvn/initiate', [], $params);
    }

    /**
     * Request delivery of the BVN OTP.
     *
     * If `session_id` is passed in `$params`, it is stripped from the body and
     * sent as the `x-session-id` header unless `$sessionId` is supplied.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function verifyBvnOtp(array $params = [], ?string $sessionId = null): array
    {
        $headers = $this->extractSessionHeader($params, $sessionId);

        return $this->transport->request('POST', '/v3/lookup/bvn/verify', [], $params, $headers);
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array<string, string>
     */
    private function extractSessionHeader(array &$params, ?string $sessionId): array
    {
        if (isset($params['session_id']) && is_string($params['session_id'])) {
            $sessionId ??= $params['session_id'];
            unset($params['session_id']);
        }
        if ($sessionId !== null && $sessionId !== '') {
            return ['x-session-id' => $sessionId];
        }

        return [];
    }
}
