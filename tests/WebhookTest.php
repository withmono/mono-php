<?php

declare(strict_types=1);

namespace Mono\Tests;

use InvalidArgumentException;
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

    public function test_parse_event_with_event_and_data(): void
    {
        $payload = '{"event":"payment.completed","data":{"reference":"ref-1","amount":100}}';

        $event = Webhook::parseEvent($payload);

        $this->assertSame('payment.completed', $event->event);
        $this->assertSame(['reference' => 'ref-1', 'amount' => 100], $event->data);
        $this->assertSame($payload, $event->raw);
    }

    public function test_parse_event_falls_back_to_type(): void
    {
        $payload = '{"type":"customer.created","data":{"id":"cust-1"}}';

        $event = Webhook::parseEvent($payload);

        $this->assertSame('customer.created', $event->event);
        $this->assertSame(['id' => 'cust-1'], $event->data);
    }

    public function test_parse_event_prefers_event_over_type(): void
    {
        $event = Webhook::parseEvent('{"event":"a.b","type":"c.d","data":{}}');

        $this->assertSame('a.b', $event->event);
    }

    public function test_parse_event_missing_data_yields_empty_array(): void
    {
        $event = Webhook::parseEvent('{"event":"payment.completed"}');

        $this->assertSame([], $event->data);
    }

    public function test_parse_event_non_object_data_yields_empty_array(): void
    {
        $this->assertSame([], Webhook::parseEvent('{"event":"x","data":"not-an-object"}')->data);
        $this->assertSame([], Webhook::parseEvent('{"event":"x","data":[1,2]}')->data);
        $this->assertSame([], Webhook::parseEvent('{"event":"x","data":null}')->data);
    }

    public function test_parse_event_no_event_name_yields_empty_string(): void
    {
        $this->assertSame('', Webhook::parseEvent('{"data":{}}')->event);
    }

    public function test_parse_event_invalid_json_throws(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Webhook::parseEvent('not json');
    }
}
