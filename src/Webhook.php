<?php

declare(strict_types=1);

namespace Mono;

use InvalidArgumentException;

/**
 * Webhook utilities.
 *
 * Mono webhook deliveries carry the signature in the `mono-webhook-secret`
 * header. Verify a delivery by computing HMAC-SHA256 (hex) of the raw
 * request body with your webhook secret and comparing it to the header.
 */
final class Webhook
{
    /**
     * Compute the HMAC-SHA256 hex signature of a raw webhook payload.
     */
    public static function computeSignature(string $payload, string $secret): string
    {
        return hash_hmac('sha256', $payload, $secret);
    }

    /**
     * Verify a Mono webhook delivery.
     *
     * @param  string  $payload  raw request body (before any decoding)
     * @param  string  $secret  your webhook secret
     * @param  string  $signature  value of the `mono-webhook-secret` header
     */
    public static function verifySignature(string $payload, string $secret, string $signature): bool
    {
        if ($signature === '') {
            return false;
        }

        return hash_equals(self::computeSignature($payload, $secret), strtolower($signature));
    }

    /**
     * Parse a raw webhook payload into a {@see WebhookEvent}.
     *
     * Parsing is defensive: the event name is read from the top-level
     * `event` field, falling back to `type`, and is an empty string when
     * neither is present. `data` must be a JSON object; when it is absent
     * or not an object, the event carries an empty array.
     *
     * @param  string  $payload  raw request body (before any decoding)
     *
     * @throws InvalidArgumentException when the payload is not valid JSON
     */
    public static function parseEvent(string $payload): WebhookEvent
    {
        $decoded = json_decode($payload, true);
        if (! is_array($decoded)) {
            throw new InvalidArgumentException('Webhook payload is not valid JSON.');
        }

        $event = $decoded['event'] ?? $decoded['type'] ?? '';
        $event = is_string($event) ? $event : '';

        $data = $decoded['data'] ?? null;
        // A JSON object decodes to an associative array; anything else
        // (absent, scalar, JSON array) is not an object.
        $data = is_array($data) && ! array_is_list($data) ? $data : [];

        return new WebhookEvent($event, $data, $payload);
    }
}
