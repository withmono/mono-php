<?php

declare(strict_types=1);

namespace Mono\Resources\Connect;

use Mono\Http\Transport;

/**
 * Connect (account information service) operations.
 */
class Connect
{
    public function __construct(private readonly Transport $transport) {}

    public function auth(): Auth
    {
        return new Auth($this->transport);
    }

    public function accounts(): Accounts
    {
        return new Accounts($this->transport);
    }

    public function transactions(): Transactions
    {
        return new Transactions($this->transport);
    }

    public function statements(): Statements
    {
        return new Statements($this->transport);
    }

    public function enrichment(): Enrichment
    {
        return new Enrichment($this->transport);
    }

    public function investments(): Investments
    {
        return new Investments($this->transport);
    }

    public function partners(): Partners
    {
        return new Partners($this->transport);
    }
}
