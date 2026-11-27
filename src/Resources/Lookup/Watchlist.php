<?php

declare(strict_types=1);

namespace Mono\Resources\Lookup;

use Mono\Http\Transport;

class Watchlist
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Run a batch watchlist screening.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function batchScreening(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/watchlist/batch', [], $params);
    }

    /**
     * Get the audit log for a screening.
     *
     * @return array<string, mixed>
     */
    public function getAuditLog(string $id): array
    {
        return $this->transport->request('GET', '/v3/lookup/watchlist/'.$id.'/audit-log');
    }

    /**
     * Get the screening report.
     *
     * @return array<string, mixed>
     */
    public function getScreeningReport(string $id): array
    {
        return $this->transport->request('GET', '/v3/lookup/watchlist/'.$id.'/report');
    }

    /**
     * Get a screening result.
     *
     * @return array<string, mixed>
     */
    public function getScreeningResult(string $id): array
    {
        return $this->transport->request('GET', '/v3/lookup/watchlist/'.$id);
    }

    /**
     * Start monitoring a subject.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function startMonitoring(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/watchlist/monitor', [], $params);
    }

    /**
     * Stop monitoring a subject.
     *
     * @return array<string, mixed>
     */
    public function stopMonitoring(string $id): array
    {
        return $this->transport->request('DELETE', '/v3/lookup/watchlist/monitor/'.$id);
    }

    /**
     * Submit a watchlist screening.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function submitScreening(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/watchlist', [], $params);
    }
}
