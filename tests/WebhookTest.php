<?php

declare(strict_types=1);

namespace Mono\Tests;

use Mono\Webhook;
use PHPUnit\Framework\TestCase;

final class WebhookTest extends TestCase
{
    public function test_valid_signature(): void
    {
        $payload = '{"event":"payment.completed","data":{"reference":"ref-1"}}';
        $signature = hash_hmac('sha256', $payload, 'whsec_test');

        $this->assertTrue(Webhook::verifySignature($payload, 'whsec_test', $signature));
    }

    public function test_invalid_signature(): void
    {
        $this->assertFalse(Webhook::verifySignature('{"event":"x"}', 'whsec_test', 'deadbeef'));
    }

    public function test_wrong_secret_rejected(): void
    {
        $payload = '{"event":"customer.created"}';
        $signature = hash_hmac('sha256', $payload, 'whsec_test');

        $this->assertFalse(Webhook::verifySignature($payload, 'wrong-secret', $signature));
    }

    public function test_empty_signature_rejected(): void
    {
        $this->assertFalse(Webhook::verifySignature('{"event":"x"}', 'whsec_test', ''));
    }

    public function test_uppercase_hex_accepted(): void
    {
        $payload = '{"event":"payment.completed"}';
        $signature = strtoupper(hash_hmac('sha256', $payload, 'whsec_test'));

        $this->assertTrue(Webhook::verifySignature($payload, 'whsec_test', $signature));
    }

    public function test_compute_signature_matches_hash_hmac(): void
    {
        $this->assertSame(
            hash_hmac('sha256', 'payload', 'secret'),
            Webhook::computeSignature('payload', 'secret'),
        );
    }
}
