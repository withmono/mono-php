# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Debug logging: `MonoClient` accepts a `logger` (any PSR-3
  `Psr\Log\LoggerInterface`) and a `debug` option. Completed requests are
  logged at `info` level (method, path, status, `duration_ms`, `bytes`); in
  debug mode the raw request and response bodies are logged at `debug`
  level. Transport-level failures are logged at `error` level. Request
  headers are never logged, so the `mono-sec-key` value can never appear in
  any log entry. Adds the `psr/log` dependency (interface-only).
- Webhook event parsing and dispatch: `Webhook::parseEvent()` returns a
  `Mono\WebhookEvent` (`event`, `data`, `raw`), parsed defensively from the
  top-level `event` (or `type`) field and `data` object. New
  `Mono\WebhookDispatcher` with `register()`, `dispatch()` and `handle()`
  (verify + parse + route).

### Removed

- `DirectDebit::signedMandateApiReferenceDeprecated()` (deprecated in the API
  reference; use `DirectDebit::createAMandate()` instead).

## [0.1.0] - 2026-11-27

### Added

- Initial release.
- `Mono\MonoClient` with options (`base_url`, `timeout`,
  `connect_timeout`, `realtime`) and injectable Guzzle `ClientInterface`.
- Full API coverage (140 operations):
  - Customers (8)
  - Connect: Auth (3), Accounts (8), Transactions (3), Statements (2),
    Enrichment (10), Investments (3), Partners (6)
  - Payments (3)
  - Direct Debit (16)
  - Disburse (14)
  - Money Operations (5)
  - Lookup (10), BVN (4), CAC (9), Phone (3), Watchlist (7)
  - Prove (6)
  - Telco (7)
  - WhatsApp Payments (11)
  - Misc (2)
- Decoded envelope responses with raw response preservation
  (`MonoClient::lastRawResponse()`).
- Typed exception taxonomy (`AuthenticationException`,
  `PermissionDeniedException`, `ValidationException`, `NotFoundException`,
  `ConflictException`, `RateLimitException`, `TimeoutException`,
  `NetworkException`, `APIException`) under the `MonoException` base,
  preserving HTTP status, decoded response and raw response.
- Webhook signature verification (`Webhook::computeSignature`,
  `Webhook::verifySignature`) based on the `mono-webhook-secret` header.
- No automatic retries (mutating payment operations are never retried).
