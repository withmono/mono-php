<?php

declare(strict_types=1);

namespace Mono;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use InvalidArgumentException;
use Mono\Http\Transport;
use Mono\Resources\Connect\Connect;
use Mono\Resources\Customers;
use Mono\Resources\DirectDebit;
use Mono\Resources\Disburse;
use Mono\Resources\Lookup;
use Mono\Resources\Misc;
use Mono\Resources\MoneyOperations;
use Mono\Resources\Payments;
use Mono\Resources\Prove;
use Mono\Resources\Telco;
use Mono\Resources\WhatsAppPayments;
use Psr\Log\LoggerInterface;

/**
 * Main Mono API client.
 *
 * The same host is used for sandbox and production; the API key determines
 * the environment. The key is sent as the `mono-sec-key` header and is
 * never logged or included in exceptions.
 *
 *     $client = new MonoClient('your-mono-sec-key');
 *     $customer = $client->customers()->createACustomerIndividual([
 *         'name' => 'Ada Obi',
 *         'email' => 'ada@example.com',
 *         'phone_number' => '+2348000000000',
 *     ]);
 */
final class MonoClient
{
    public const DEFAULT_BASE_URL = 'https://api.withmono.com';

    private Transport $transport;

    private ?Customers $customers = null;

    private ?Connect $connect = null;

    private ?Payments $payments = null;

    private ?DirectDebit $directDebit = null;

    private ?Disburse $disburse = null;

    private ?MoneyOperations $moneyOperations = null;

    private ?Lookup $lookup = null;

    private ?Prove $prove = null;

    private ?Telco $telco = null;

    private ?WhatsAppPayments $whatsappPayments = null;

    private ?Misc $misc = null;

    /**
     * @param array{
     *     base_url?: string,
     *     timeout?: float,
     *     connect_timeout?: float,
     *     realtime?: bool,
     *     logger?: ?LoggerInterface,
     *     debug?: bool,
     * } $options
     */
    public function __construct(
        string $apiKey,
        array $options = [],
        ?ClientInterface $httpClient = null,
    ) {
        if (trim($apiKey) === '') {
            throw new InvalidArgumentException('Mono API key must not be empty.');
        }

        $baseURL = rtrim((string) ($options['base_url'] ?? self::DEFAULT_BASE_URL), '/');
        $timeout = (float) ($options['timeout'] ?? 30.0);
        $connectTimeout = (float) ($options['connect_timeout'] ?? 10.0);
        $realtime = (bool) ($options['realtime'] ?? false);
        $logger = $options['logger'] ?? null;
        $logger = $logger instanceof LoggerInterface ? $logger : null;
        $debug = (bool) ($options['debug'] ?? false);

        $client = $httpClient ?? new Client([
            'timeout' => $timeout,
            'connect_timeout' => $connectTimeout,
            'http_errors' => false,
        ]);

        $this->transport = new Transport($client, $apiKey, $baseURL, $realtime, $logger, $debug);
    }

    public function customers(): Customers
    {
        return $this->customers ??= new Customers($this->transport);
    }

    public function connect(): Connect
    {
        return $this->connect ??= new Connect($this->transport);
    }

    public function payments(): Payments
    {
        return $this->payments ??= new Payments($this->transport);
    }

    public function directDebit(): DirectDebit
    {
        return $this->directDebit ??= new DirectDebit($this->transport);
    }

    public function disburse(): Disburse
    {
        return $this->disburse ??= new Disburse($this->transport);
    }

    public function moneyOperations(): MoneyOperations
    {
        return $this->moneyOperations ??= new MoneyOperations($this->transport);
    }

    public function lookup(): Lookup
    {
        return $this->lookup ??= new Lookup($this->transport);
    }

    public function prove(): Prove
    {
        return $this->prove ??= new Prove($this->transport);
    }

    public function telco(): Telco
    {
        return $this->telco ??= new Telco($this->transport);
    }

    public function whatsappPayments(): WhatsAppPayments
    {
        return $this->whatsappPayments ??= new WhatsAppPayments($this->transport);
    }

    public function misc(): Misc
    {
        return $this->misc ??= new Misc($this->transport);
    }

    /**
     * Enable or disable the `x-realtime` request header (Connect realtime
     * endpoints).
     */
    public function setRealtime(bool $realtime): self
    {
        $this->transport->setRealtime($realtime);

        return $this;
    }

    /**
     * Raw body of the most recent request, if any.
     */
    public function lastRawResponse(): ?string
    {
        return $this->transport->lastRawResponse();
    }
}
