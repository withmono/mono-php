# Mono PHP SDK

Official PHP SDK for the [Mono](https://www.withmono.com) payments API.

The SDK covers the full documented API surface: Customers, Connect, Payments,
Direct Debit (mandates), Disburse, Money Operations, Lookup, Prove, Telco,
WhatsApp Payments and Misc — 140 operations.

## Requirements

- PHP 8.1+
- A Mono API key (`mono-sec-key`) from the [Mono dashboard](https://dashboard.withmono.com)

## Installation

```sh
composer require withmono/mono-php
```

## Quick start

```php
<?php

use Mono\MonoClient;

require 'vendor/autoload.php';

// The same host is used for sandbox and production; the key
// determines the environment.
$mono = new MonoClient('your-mono-sec-key');

// Create an individual customer.
$customer = $mono->customers()->createACustomerIndividual([
    'name' => 'Ada Obi',
    'email' => 'ada@example.com',
    'phone_number' => '+2348000000000',
]);
echo $customer['data']['id'];

// Initiate a one-time payment (amounts are in minor currency units).
$payment = $mono->payments()->initiateOnetimePayment([
    'reference' => 'order-123',
    'amount' => 150000, // 1,500.00 NGN
    'customer_email' => 'ada@example.com',
]);
echo $payment['data']['status'];
```

## Configuration

```php
use Mono\MonoClient;

$mono = new MonoClient(
    'your-mono-sec-key',
    [
        'base_url' => 'https://api.withmono.com', // default; override for tests
        'timeout' => 30.0,                        // request timeout (seconds)
        'connect_timeout' => 10.0,                // connect timeout (seconds)
        'realtime' => false,                      // send `x-realtime: 1` (Connect realtime endpoints)
    ],
);

// A custom Guzzle client (or any ClientInterface) can be injected:
$mono = new MonoClient('your-mono-sec-key', [], $myGuzzleClient);
```

## Resources

| Resource | Access | Example |
| --- | --- | --- |
| Customers | `$mono->customers()` | `createACustomerBusiness`, `listAllCustomers` |
| Connect | `$mono->connect()` | `$mono->connect()->accounts()->accountBalance($id)` |
| Payments | `$mono->payments()` | `initiateOnetimePayment`, `verifyPaymentStatus` |
| Direct Debit | `$mono->directDebit()` | `createAMandate`, `debitAccount` |
| Disburse | `$mono->disburse()` | `createInstantDisbursement` |
| Money Operations | `$mono->moneyOperations()` | `createASubaccount`, `refund` |
| Lookup | `$mono->lookup()` | `$mono->lookup()->bvn()->fetchBvnDetails($req)` |
| Prove | `$mono->prove()` | `initiateProve` |
| Telco | `$mono->telco()` | `telcoLogin`, `telcoBalances` |
| WhatsApp Payments | `$mono->whatsappPayments()` | `initiateOneTimeFundRequest` |
| Misc | `$mono->misc()` | `bankCoverage`, `nameEnquiry` |

Connect sub-resources: `auth()`, `accounts()`, `transactions()`,
`statements()`, `enrichment()`, `investments()`, `partners()`. Lookup
sub-resources: `bvn()`, `cac()`, `phone()`, `watchlist()`.

## Responses

Every method returns the decoded Mono envelope as an associative array:

```php
$response = $mono->customers()->retrieveACustomer('customer-id');

$response['status'];    // 200
$response['success'];   // true
$response['message'];   // "Success"
$response['data'];      // payload (defensively decoded)

$mono->lastRawResponse(); // raw JSON of the last response body
```

Amounts are in **minor currency units** (e.g. kobo for NGN). The SDK never
converts them to major units.

Unknown response fields are never rejected; the decoded array always contains
the full payload as sent by the API.

## Error handling

Non-2xx responses, network failures and timeouts throw exceptions from
`Mono\Exceptions`, with the HTTP status and Mono response details preserved:

```php
use Mono\Exceptions\{
    AuthenticationException,   // 401
    PermissionDeniedException, // 403
    ValidationException,       // 400 / 422
    NotFoundException,         // 404
    ConflictException,         // 409
    RateLimitException,        // 429
    TimeoutException,
    NetworkException,
    APIException,              // other non-2xx
    MonoException,             // base class
};

try {
    $mono->directDebit()->retrieveAMandate('mandate-id');
} catch (MonoException $e) {
    $e->getStatusCode();     // HTTP status code
    $e->getResponse();       // decoded Mono error body
    $e->getRawResponse();    // raw response content
}
```

The API key is never included in exception messages, logs or debug output.
Requests are **never retried automatically** — in particular, mutating
payment operations are not retried, so the SDK cannot create duplicate
transactions.

## Webhooks

Verify webhook deliveries using your webhook secret and the
`mono-webhook-secret` request header:

```php
use Mono\Webhook;

$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_MONO_WEBHOOK_SECRET'] ?? '';

if (!Webhook::verifySignature($payload, 'your-webhook-secret', $signature)) {
    http_response_code(400);
    exit;
}
// process the event
```

## Testing

```sh
composer test
```

The test suite is fully mocked (Guzzle MockHandler) and requires no live
credentials.

## Versioning

This SDK follows [Semantic Versioning](https://semver.org). Breaking changes
to the public API only land in major versions; the changelog is maintained in
[CHANGELOG.md](CHANGELOG.md).

## License

[MIT](LICENSE)
