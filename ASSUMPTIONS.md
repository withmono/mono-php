# Assumptions

Per the engineering standard, places where the documentation was unclear are
implemented from the documented contract and recorded here for review.

## Webhook verification algorithm

`Webhook::verifySignature` computes HMAC-SHA256 (hex) of the raw request body
keyed with the shared webhook secret and compares it, constant-time and
case-insensitively, to the value of the `mono-webhook-secret` header. Confirm
against the published webhook guide.

## Webhook event envelope

`Webhook::parseEvent` assumes deliveries carry a top-level `event` field
(falling back to `type`) naming the event, plus a `data` object with the
payload. Parsing is defensive: a missing event name becomes an empty string,
and a missing or non-object `data` becomes an empty array, so malformed or
future envelope shapes degrade gracefully instead of throwing (only invalid
JSON throws). Confirm against the published webhook guide.

## `x-realtime` header

`'realtime' => true` (or `MonoClient::setRealtime(true)`) sends
`x-realtime: 1` on every request. The documented realtime Connect endpoints
are the intended consumers; the header is harmless on other endpoints, but
confirm whether per-request opt-in is preferred.

## `fetchBvnDetails` vs `fetchBvnDetailsLegacy`

The API mapping lists two distinct routes (`POST /v3/lookup/bvn/details` and
`POST /v3/lookup/bvn`) under the same operation name "Fetch BVN Details".
Both are implemented as separate methods; the latter is named
`fetchBvnDetailsLegacy` to disambiguate.

## Query parameters

GET operations that may take query parameters accept an optional
`array $query = []` of query parameters rather than a typed query object,
because the documented query parameters per endpoint are not fully
specified. Callers pass only documented parameters.

## Request body fields

Request arrays contain conservative, well-known fields from the public API
reference (e.g. mandate creation: `customer`, `bank_code`, `account_number`,
`amount`, `currency`, `frequency`, `mandate_type`, `narration`). Fields that
could not be confirmed are omitted rather than invented. Notably:

- `Connect\Partners::reauthSession` mirrors `reauthLogin`
  (`username`/`password`); the documented body may differ.
- `creditWorthiness` sends an empty JSON object (no documented body
  parameters).
- `Telco` login/OTP/token-exchange fields (`phone`, `network`, `otp`,
  `token`, `provider`) follow typical Mono telco naming.

## Shared-route operations

Distinct documented operations that share a route are separate methods:
`initiateOnetimePayment` vs `initiateMandateAuthorisation`
(`POST /v2/payments/initiate`), `createInstantDisbursement` vs
`createScheduledDisbursement`, `initiateOneTimeFundRequest` vs
`initiateRecurringFundRequest`, `initiateAccountLinking` vs
`accountReauthorisation`, `retrieveAMandate` vs
`retrieveAMandateViaReference` (the latter sends a `reference` query
parameter), `createAMandate` vs `signedMandateApiReferenceDeprecated`.

## Timeout detection

Guzzle 7 reports cURL connection timeouts (error 28) as
`GuzzleHttp\Exception\ConnectException`. The transport classifies a
`ConnectException` whose message contains "timed out" as
`TimeoutException`; all other `ConnectException`s are `NetworkException`.

## Response models

Resources return the full decoded envelope array (`status`, `success`,
`message`, `data`, plus any extra fields). Response fields are treated
defensively: unknown fields are preserved, missing fields are simply absent.
