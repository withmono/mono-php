<?php

declare(strict_types=1);

namespace Mono;

use InvalidArgumentException;

/**
 * Routes parsed webhook events to registered handlers.
 *
 * Handlers are callables receiving the parsed {@see WebhookEvent}.
 *
 *     $dispatcher = (new WebhookDispatcher)
 *         ->register('payment.completed', function (WebhookEvent $event) {
 *             // $event->data holds the payload
 *         });
 *
 *     $event = $dispatcher->handle($payload, $webhookSecret, $signature);
 *
 * @see Webhook::parseEvent()
 */
final class WebhookDispatcher
{
    /** @var array<string, callable> */
    private array $handlers = [];

    /**
     * Register a handler for an exact event name.
     *
     * @param  callable(WebhookEvent): mixed  $handler
     */
    public function register(string $eventType, callable $handler): self
    {
        $this->handlers[$eventType] = $handler;

        return $this;
    }

    /**
     * Parse a raw payload and dispatch it to the handler registered for
     * the exact event name.
     *
     * When no handler is registered for the event, the parsed event is
     * returned without error and nothing is called. Handler exceptions
     * propagate to the caller.
     *
     * @throws InvalidArgumentException when the payload is not valid JSON
     */
    public function dispatch(string $payload): WebhookEvent
    {
        $event = Webhook::parseEvent($payload);

        $handler = $this->handlers[$event->event] ?? null;
        if ($handler !== null) {
            $handler($event);
        }

        return $event;
    }

    /**
     * Verify, parse and dispatch a delivery in one step.
     *
     * Returns `null` when the signature is invalid; nothing is parsed or
     * dispatched in that case.
     *
     * @throws InvalidArgumentException when the signature is valid but the payload is not valid JSON
     */
    public function handle(string $payload, string $secret, string $signature): ?WebhookEvent
    {
        if (! Webhook::verifySignature($payload, $secret, $signature)) {
            return null;
        }

        return $this->dispatch($payload);
    }
}
