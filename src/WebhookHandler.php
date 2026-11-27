<?php

namespace Vanryx;

class WebhookHandler
{
    /**
     * @param array<string, mixed> $payload
     * @param string|null $signatureHeader
     * @param string|null $secret
     * @return bool
     */
    public function validateSignature(array $payload, ?string $signatureHeader = null, ?string $secret = null): bool
    {
        // TODO: Implement HMAC signature verification when supported by the API.
        // For now, merchants can pass a secret token in callback_url.
        return true;
    }

    /**
     * Generates a unique key for deduplication.
     *
     * @param array<string, mixed> $payload
     * @return string
     */
    public function eventDedupeKey(array $payload): string
    {
        $event = $payload['event'] ?? 'unknown';
        $txId = $payload['transaction']['tx_id'] ?? 'unknown';

        return "{$event}:{$txId}";
    }

    /**
     * Checks if the payment is fulfilled.
     *
     * @param array<string, mixed> $payload
     * @return bool
     */
    public function isInvoiceFulfilled(array $payload): bool
    {
        return ($payload['transaction']['fulfilled'] ?? false) === true;
    }
}
