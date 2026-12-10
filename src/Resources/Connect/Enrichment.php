<?php

declare(strict_types=1);

namespace Mono\Resources\Connect;

use Mono\Http\Transport;

/**
 * Connect enrichment operations (statement insights, transaction
 * categorisation, transaction metadata, job tracking).
 */
class Enrichment
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Fetch an enrichment record by job ID.
     *
     * @return array<string, mixed>
     */
    public function enrichmentRecords(string $jobId): array
    {
        return $this->transport->request('GET', '/v2/enrichments/record/'.$jobId);
    }

    /**
     * Track the status of an account job.
     *
     * @return array<string, mixed>
     */
    public function jobTracker(string $id): array
    {
        return $this->transport->request('GET', '/v2/accounts/jobs/'.$id);
    }

    /**
     * Fetch statement insights for a linked account.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function statementInsights(string $id, array $query = []): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/statement/insights', $query);
    }

    /**
     * Fetch the statement insights records of an enrichment job.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function statementInsightsRecords(string $id, array $query = []): array
    {
        return $this->transport->request('GET', '/v2/enrichments/'.$id.'/statement-insights/records', $query);
    }

    /**
     * Request transaction categorisation for a linked account.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function transactionCategorisation(string $id, array $params = []): array
    {
        return $this->transport->request('POST', '/v2/accounts/'.$id.'/transactions/categorise', [], $params === [] ? null : $params);
    }

    /**
     * Fetch the transaction categorisation records of an enrichment job.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function transactionCategorisationRecords(array $query = []): array
    {
        return $this->transport->request('GET', '/v1/enrichments/transaction-categorisation/records', $query);
    }

    /**
     * Upload transaction categorisation enrichment data.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function transactionCategorisationUpload(array $params = []): array
    {
        return $this->transport->request('POST', '/v2/enrichments/transaction-categorisation', [], $params === [] ? null : $params);
    }

    /**
     * Request transaction metadata for a linked account.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function transactionMetadata(string $id, array $params = []): array
    {
        return $this->transport->request('POST', '/v2/accounts/'.$id.'/transactions/metadata', [], $params === [] ? null : $params);
    }

    /**
     * Fetch the transaction metadata records of an enrichment job.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function transactionMetadataRecords(array $query = []): array
    {
        return $this->transport->request('GET', '/v1/enrichments/transaction-metadata/records', $query);
    }

    /**
     * Upload transaction metadata enrichment data.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function transactionMetadataUpload(array $params = []): array
    {
        return $this->transport->request('POST', '/v2/enrichments/transaction-metadata', [], $params === [] ? null : $params);
    }
}
