<?php

namespace Vanryx;

class WebhookHandler
{
    /**
     * NOTE: Signature verification is NOT yet active or enforced by the API.
     * This method currently returns true. Merchants should use a secret token
     * in their callback_url for security until HMAC is implemented.
     *
     * @param array<string, mixed> $payload
     * @param string|null $signatureHeader
     * @param string|null $secret
     * @return bool
     */
    public function validateSignature(array $payload, ?string $signatureHeader = null, ?string $secret = null): bool
    {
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
     * Checks if the invoice is fulfilled.
     *
     * @param array<string, mixed> $payload
     * @return bool
     */
    public function isInvoiceFulfilled(array $payload): bool
    {
        return ($payload['type'] ?? '') === 'Invoice' && ($payload['fulfilled'] ?? false) === true;
    }
}
