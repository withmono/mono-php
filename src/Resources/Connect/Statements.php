<?php

declare(strict_types=1);

namespace Mono\Resources\Connect;

use Mono\Http\Transport;

/**
 * Connect statement operations.
 */
class Statements
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Generate the statement (PDF) of a linked account.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function statements(string $id, array $query = []): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/statement', $query);
    }

    /**
     * Poll the status of a statement PDF generation job.
     *
     * @return array<string, mixed>
     */
    public function pollPdfStatus(string $id, string $jobId): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/statement/jobs/'.$jobId);
    }
}
