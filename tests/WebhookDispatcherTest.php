<?php

declare(strict_types=1);

namespace Mono\Tests;

use LogicException;
use Mono\Webhook;
use Mono\WebhookDispatcher;
use Mono\WebhookEvent;
use PHPUnit\Framework\TestCase;

final class WebhookDispatcherTest extends TestCase
{
    public function test_register_is_fluent(): void
    {
        $dispatcher = new WebhookDispatcher;

        $this->assertSame($dispatcher, $dispatcher->register('a.b', static function (WebhookEvent $e): void {}));
    }

    public function test_dispatch_routes_to_correct_handler(): void
    {
        $seen = [];
        $dispatcher = new WebhookDispatcher;
        $dispatcher
            ->register('payment.completed', static function (WebhookEvent $event) use (&$seen): void {
                $seen[] = $event->event;
            })
            ->register('customer.created', static function (WebhookEvent $event) use (&$seen): void {
                $seen[] = $event->event;
            });

        $event = $dispatcher->dispatch('{"event":"payment.completed","data":{"reference":"ref-1"}}');

        $this->assertSame(['payment.completed'], $seen);
        $this->assertSame('payment.completed', $event->event);
        $this->assertSame(['reference' => 'ref-1'], $event->data);
    }

    public function test_unregistered_event_returns_event_without_calling_anything(): void
    {
        $called = false;
        $dispatcher = (new WebhookDispatcher)
            ->register('payment.completed', static function (WebhookEvent $event) use (&$called): void {
                $called = true;
            });

        $event = $dispatcher->dispatch('{"event":"disbursement.paid","data":{"id":"d-1"}}');

        $this->assertFalse($called);
        $this->assertSame('disbursement.paid', $event->event);
        $this->assertSame(['id' => 'd-1'], $event->data);
    }

    public function test_handler_exception_propagates(): void
    {
        $dispatcher = (new WebhookDispatcher)
            ->register('payment.completed', static function (WebhookEvent $event): void {
                throw new LogicException('handler blew up');
            });

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('handler blew up');

        $dispatcher->dispatch('{"event":"payment.completed","data":{}}');
    }

    public function test_handle_with_valid_signature_dispatches(): void
    {
        $payload = '{"event":"payment.completed","data":{"reference":"ref-1"}}';
        $signature = Webhook::computeSignature($payload, 'whsec_test');

        $seen = [];
        $dispatcher = (new WebhookDispatcher)
            ->register('payment.completed', static function (WebhookEvent $event) use (&$seen): void {
                $seen[] = $event->data;
            });

        $event = $dispatcher->handle($payload, 'whsec_test', $signature);

        $this->assertNotNull($event);
        $this->assertSame([['reference' => 'ref-1']], $seen);
    }

    public function test_handle_with_invalid_signature_returns_null_and_does_not_dispatch(): void
    {
        $payload = '{"event":"payment.completed","data":{"reference":"ref-1"}}';

        $called = false;
        $dispatcher = (new WebhookDispatcher)
            ->register('payment.completed', static function (WebhookEvent $event) use (&$called): void {
                $called = true;
            });

        $this->assertNull($dispatcher->handle($payload, 'whsec_test', 'deadbeef'));
        $this->assertNull($dispatcher->handle($payload, 'whsec_test', ''));
        $this->assertFalse($called);
    }
}
