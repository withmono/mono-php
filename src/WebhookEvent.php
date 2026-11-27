<?php

declare(strict_types=1);

namespace Mono;

/**
 * A parsed Mono webhook event.
 *
 * @see Webhook::parseEvent()
 */
final class WebhookEvent
{
    /**
     * @param  array<string, mixed>  $data  event payload; `[]` when absent or not an object
     * @param  string  $raw  the full raw payload as received
     */
    public function __construct(
        public readonly string $event,
        public readonly array $data,
        public readonly string $raw,
    ) {}
}
