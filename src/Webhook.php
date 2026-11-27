<?php

declare(strict_types=1);

namespace Mono;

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
}
